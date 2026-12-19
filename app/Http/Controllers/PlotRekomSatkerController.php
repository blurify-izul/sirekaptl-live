<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use DataTables;
use App\Services\RecommendationSummary;

class PlotRekomSatkerController extends Controller
{
    private const POSISI_TL = [
        'Diproses Satker/ SetUnor',
        'Diproses ITJEN',
        'Diproses SiPTL',
        'Diproses UKI',
        'Selesai',
    ];

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('ptl_level_3 as p')
                ->join('ptl_level_0 as l', 'l.id', '=', 'p.id_lhp')
                ->join('ptl_level_2 as r', 'r.id', '=', 'p.id_rekomendasi')
                ->leftJoin('satker as s', 's.id', '=', 'p.id_satker')
                ->leftJoin('unor as u', 'u.id', '=', 's.id_unor')
                ->leftJoin('itjen as i', 'i.id', '=', 'u.id_itjen')
                ->select('p.id', 'p.nomor_lhp', 'p.no_reff_idt', 'p.kode_satker',
                    'p.nilai_rekomendasi_idr', 'p.nilai_rekomendasi_usd', 'p.nilai_rekomendasi_eu', 'p.nilai_rekomendasi_krw',
                    'p.nilai_ss_idr',
                    'r.rekomendasi', 'l.tahun', 's.nama as nama_satker', 'u.nama as nama_unor', 'i.nama as nama_itjen')
                ->where('p.is_active', 1);
            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
        }
        return view('grid.gridPlotRekomSatker');
    }

    public function form($id = null)
    {
        if (!session('user') || session('user')->access_type !== 'full') abort(403);
        $edit = $id ? DB::table('ptl_level_3 as p')->join('ptl_level_0 as l', 'l.id', '=', 'p.id_lhp')
            ->join('ptl_level_2 as r', 'r.id', '=', 'p.id_rekomendasi')
            ->leftJoin('ptl_dump as d', 'd.id', '=', 'p.id_ptl_dump')
            ->where('p.id', $id)->select('p.*', 'l.nomor_lhp', 'r.rekomendasi', 'd.status_posisi_dokumen')->first() : null;
        if ($id && !$edit) abort(404);
        $lhp = DB::table('ptl_level_0')->where('is_active', 1)->orderBy('tahun', 'desc')->get();
        $rekomendasi = DB::table('ptl_level_2 as r')->join('ptl_level_0 as l', 'l.id', '=', 'r.id_lhp')
            ->where('r.is_active', 1)->select('r.id', 'r.id_lhp', 'r.no_reff_idt', 'r.rekomendasi', 'l.nomor_lhp')
            ->orderBy('l.tahun', 'desc')->get();
        $satker = DB::table('satker as s')->leftJoin('unor as u', 'u.id', '=', 's.id_unor')
            ->leftJoin('itjen as i', 'i.id', '=', 'u.id_itjen')->where('s.is_active', 1)
            ->select('s.*', 'u.nama as nama_unor', 'i.nama as nama_itjen')->orderBy('i.kode')->orderBy('u.order_number')->orderBy('s.kode')->get();
        $posisiTl = self::POSISI_TL;
        return view('forms.formPlotRekomSatker', compact('edit', 'lhp', 'rekomendasi', 'satker', 'posisiTl'));
    }

    public function save(Request $request)
    {
        if (!session('user') || session('user')->access_type !== 'full') abort(403);
        $request->validate([
            'id' => 'nullable|integer|exists:ptl_level_3,id',
            'id_lhp' => 'required|integer|exists:ptl_level_0,id',
            'id_rekomendasi' => 'required|integer|exists:ptl_level_2,id',
            'id_satker' => 'required|integer|exists:satker,id',
            'status_posisi_dokumen' => ['nullable', 'string', Rule::in(self::POSISI_TL)],
            'nilai_rekomendasi_idr' => 'nullable|numeric|min:0',
            'nilai_rekomendasi_usd' => 'nullable|numeric|min:0',
            'nilai_rekomendasi_eu' => 'nullable|numeric|min:0',
            'nilai_rekomendasi_krw' => 'nullable|numeric|min:0',
            'nilai_ss_idr' => 'nullable|numeric|min:0',
            'nilai_ss_usd' => 'nullable|numeric|min:0',
            'nilai_ss_eu' => 'nullable|numeric|min:0',
            'nilai_ss_krw' => 'nullable|numeric|min:0',
        ]);
        $recommendation = DB::table('ptl_level_2')->where('id', $request->id_rekomendasi)->first();
        if ((int) $recommendation->id_lhp !== (int) $request->id_lhp) {
            return back()->withErrors(['id_rekomendasi' => 'Rekomendasi harus berasal dari LHP yang dipilih.'])->withInput();
        }
        $duplicate = DB::table('ptl_level_3')->where('id_rekomendasi', $recommendation->id)
            ->where('id_satker', $request->id_satker)->where('is_active', 1);
        if ($request->id) $duplicate->where('id', '<>', $request->id);
        if ($duplicate->exists()) return back()->withErrors(['id_satker' => 'Satker tersebut sudah ditugaskan pada rekomendasi ini.'])->withInput();

        DB::transaction(function () use ($request, $recommendation) {
            $lhp = DB::table('ptl_level_0')->where('id', $request->id_lhp)->first();
            $satker = DB::table('satker')->where('id', $request->id_satker)->first();
            $now = date('Y-m-d H:i:s');
            $position = $request->input('status_posisi_dokumen');
            if ($request->id) {
                $plot = DB::table('ptl_level_3')->where('id', $request->id)->lockForUpdate()->first();
                if ($position !== null) {
                    $dump = DB::table('ptl_dump')->where('id', $plot->id_ptl_dump);
                    $transaction = DB::table('ptl_level_4')->where('id_rekom_satker', $plot->id)
                        ->where('is_active', 1)->orderByDesc('is_last')->orderByDesc('no_urut')->orderByDesc('id')
                        ->lockForUpdate()->first(['id','status_posisi_dokumen']);
                    if ($transaction) {
                        DB::table('ptl_level_4')->where('id', $transaction->id)
                            ->update(['status_posisi_dokumen' => $position]);
                    } else {
                        $this->createInitialTransaction($plot->id, $plot->id_lhp, $position, $now);
                    }
                    if ($dump->exists()) {
                        $dump->update(['status_posisi_dokumen' => $position]);
                    } else {
                        $plot->id_ptl_dump = $this->createDump($request, $lhp, $recommendation, $satker, $position, $plot->id);
                    }
                }
                DB::table('ptl_level_3')->where('id', $request->id)->update([
                    'id_satker' => $satker->id, 'kode_satker' => $satker->kode,
                    'id_ptl_dump' => $plot->id_ptl_dump,
                    'nilai_rekomendasi_idr' => $request->input('nilai_rekomendasi_idr', 0),
                    'nilai_rekomendasi_usd' => $request->input('nilai_rekomendasi_usd', 0),
                    'nilai_rekomendasi_eu' => $request->input('nilai_rekomendasi_eu', 0),
                    'nilai_rekomendasi_krw' => $request->input('nilai_rekomendasi_krw', 0),
                    'nilai_ss_idr' => $request->input('nilai_ss_idr', 0),
                    'nilai_ss_usd' => $request->input('nilai_ss_usd', 0),
                    'nilai_ss_eu' => $request->input('nilai_ss_eu', 0),
                    'nilai_ss_krw' => $request->input('nilai_ss_krw', 0),
                    'is_setoran' => ((float) $request->input('nilai_rekomendasi_idr', 0) + (float) $request->input('nilai_rekomendasi_usd', 0) + (float) $request->input('nilai_rekomendasi_eu', 0) + (float) $request->input('nilai_rekomendasi_krw', 0)) > 0 ? 'ya' : 'tidak',
                    'modified_date' => $now, 'modified_user' => session('user')->name,
                ]);
                $after = (array) DB::table('ptl_level_3')->where('id', $plot->id)->first();
                if ($position !== null) {
                    $plot->status_posisi_dokumen = $transaction->status_posisi_dokumen ?? null;
                    $after['status_posisi_dokumen'] = $position;
                }
                \App\Http\Middleware\ActivityLog::recordAssignment('ptl_level_3', $plot->id, (array) $plot, $after);
                return;
            }
            $position = $position ?? self::POSISI_TL[0];
            $dumpId = $this->createDump($request, $lhp, $recommendation, $satker, $position);
            $id3 = DB::table('ptl_level_3')->insertGetId([
                'id_ptl_dump' => $dumpId,
                'id_rekomendasi' => $recommendation->id, 'rekomendasi_text' => $recommendation->rekomendasi,
                'nomor_lhp' => $lhp->nomor_lhp, 'no_reff_lhp' => $recommendation->no_reff_lhp,
                'no_reff_idt' => $recommendation->no_reff_idt, 'id_lhp' => $lhp->id,
                'id_satker' => $satker->id, 'kode_satker' => $satker->kode,
                'nilai_rekomendasi_idr' => $request->input('nilai_rekomendasi_idr', 0),
                'nilai_rekomendasi_usd' => $request->input('nilai_rekomendasi_usd', 0),
                'nilai_rekomendasi_eu' => $request->input('nilai_rekomendasi_eu', 0),
                'nilai_rekomendasi_krw' => $request->input('nilai_rekomendasi_krw', 0),
                'nilai_ss_idr' => $request->input('nilai_ss_idr', 0),
                'nilai_ss_usd' => $request->input('nilai_ss_usd', 0),
                'nilai_ss_eu' => $request->input('nilai_ss_eu', 0),
                'nilai_ss_krw' => $request->input('nilai_ss_krw', 0),
                'is_setoran' => ((float) $request->input('nilai_rekomendasi_idr', 0) + (float) $request->input('nilai_rekomendasi_usd', 0) + (float) $request->input('nilai_rekomendasi_eu', 0) + (float) $request->input('nilai_rekomendasi_krw', 0)) > 0 ? 'ya' : 'tidak', 'tipe_rekomendasi' => 'Non Reguler',
                'is_active' => 1, 'add_date' => $now, 'add_user' => session('user')->name,
            ]);
            $this->createInitialTransaction($id3, $lhp->id, $position, $now);
            $after = (array) DB::table('ptl_level_3')->where('id', $id3)->first();
            $after['status_posisi_dokumen'] = $position;
            \App\Http\Middleware\ActivityLog::recordAssignment('ptl_level_3', $id3, [], $after);
        });
        RecommendationSummary::recalculate($recommendation->id);
        return redirect('/plot-rekom-satker')->with('notif', ['type' => 'success', 'notification' => 'Plot rekomendasi ke satker berhasil disimpan.']);
    }

    private function createInitialTransaction(int $plotId, int $lhpId, string $position, string $now): void
    {
        $bs = DB::table('status_tl')->where('kode', 'BS')->value('id');
        DB::table('ptl_level_4')->insert([
            'id_rekom_satker' => $plotId, 'id_lhp' => $lhpId, 'no_urut' => 1,
            'tanggal_tl' => date('Y-m-d'), 'nilai_tl_idr' => 0, 'nilai_uki_idr' => 0,
            'nilai_itjen_idr' => 0, 'nilai_unor_idr' => 0, 'id_status_siptl' => $bs,
            'status_posisi_dokumen' => $position,
            'id_status_unor' => $bs, 'workflow_status' => 1, 'tl_type' => 'Reguler',
            'is_last' => 1, 'is_active' => 1, 'add_date' => $now, 'add_user' => session('user')->name,
        ]);
    }

    private function createDump(Request $request, $lhp, $recommendation, $satker, string $position, $plotId = null): int
    {
        $latest = $plotId ? DB::table('ptl_level_4 as tl')
            ->leftJoin('status_tl as siptl', 'siptl.id', '=', 'tl.id_status_siptl')
            ->leftJoin('status_tl as unor', 'unor.id', '=', 'tl.id_status_unor')
            ->where('tl.id_rekom_satker', $plotId)->where('tl.is_active', 1)
            ->orderByDesc('tl.is_last')->orderByDesc('tl.no_urut')
            ->first(['tl.workflow_status', 'siptl.kode as status_siptl', 'unor.kode as status_unor']) : null;

        $row = [
            'nomor_lhp' => $lhp->nomor_lhp,
            'tahun_lhp' => $lhp->tahun,
            'no_reff_lhp' => $recommendation->no_reff_lhp,
            'no_reff_idt' => $recommendation->no_reff_idt,
            'rekomendasi_temuan_besar' => $recommendation->rekomendasi,
            'kode_satker_baru' => $satker->kode,
            'satker_baru' => $satker->nama,
            'status_posisi_dokumen' => $position,
            'status_siptl' => $latest->status_siptl ?? 'BS',
            'status_unor' => $latest->status_unor ?? 'BS',
            'workflow_status' => $latest->workflow_status ?? 1,
        ];
        foreach (['idr', 'usd', 'eu', 'krw'] as $currency) {
            $row["nilai_rekomendasi_{$currency}"] = $request->input("nilai_rekomendasi_{$currency}") ?? 0;
            $row["nilai_ss_{$currency}"] = $request->input("nilai_ss_{$currency}") ?? 0;
        }
        return DB::table('ptl_dump')->insertGetId($row);
    }

    public function delete($id)
    {
        if (!session('user') || session('user')->access_type !== 'full') abort(403);
        $recommendationId = DB::table('ptl_level_3')->where('id', $id)->value('id_rekomendasi');
        DB::transaction(function () use ($id) {
            $now = date('Y-m-d H:i:s');
            DB::table('ptl_level_3')->where('id', $id)->update(['is_active' => 0, 'deleted_date' => $now, 'deleted_user' => session('user')->name]);
            DB::table('ptl_level_4')->where('id_rekom_satker', $id)->update(['is_active' => 0, 'deleted_date' => $now, 'deleted_user' => session('user')->name]);
        });
        if ($recommendationId) RecommendationSummary::recalculate($recommendationId);
        return redirect('/plot-rekom-satker')->with('notif', ['type' => 'success', 'notification' => 'Plot rekomendasi berhasil dinonaktifkan.']);
    }
}
