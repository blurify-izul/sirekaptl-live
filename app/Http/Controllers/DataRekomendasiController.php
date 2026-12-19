<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DataTables;
use App\Services\RecommendationSummary;

class DataRekomendasiController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('ptl_level_2 as r')
                ->join('ptl_level_0 as l', 'l.id', '=', 'r.id_lhp')
                ->join('ptl_level_1 as t', 't.id', '=', 'r.id_temuan')
                ->select('r.id', 'r.no_reff_lhp', 'r.no_reff_idt', 'r.rekomendasi',
                    'r.rekomendasi_nilai_idr', 'r.rekomendasi_nilai_usd', 'r.rekomendasi_nilai_euro', 'r.rekomendasi_nilai_krw',
                    'r.nilai_ss_idr', 'r.nilai_ss_usd', 'r.nilai_ss_eu', 'r.nilai_ss_krw',
                    'r.tagging_temuan', 'l.nomor_lhp', 'l.tahun', 't.temuan')
                ->where('r.is_active', 1);
            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
        }
        return view('grid.gridRekomendasi');
    }

    public function form($id = null)
    {
        if (!session('user') || session('user')->access_type !== 'full') abort(403);
        $edit = $id ? DB::table('ptl_level_2 as r')->join('ptl_level_0 as l', 'l.id', '=', 'r.id_lhp')
            ->join('ptl_level_1 as t', 't.id', '=', 'r.id_temuan')->where('r.id', $id)
            ->select('r.*', 'l.nomor_lhp', 't.temuan')->first() : null;
        if ($id && !$edit) abort(404);
        $lhp = DB::table('ptl_level_0')->where('is_active', 1)->orderBy('tahun', 'desc')->get();
        $temuan = DB::table('ptl_level_1 as t')->join('ptl_level_0 as l', 'l.id', '=', 't.id_lhp')
            ->where('t.is_active', 1)->select('t.id', 't.id_lhp', 't.temuan', 'l.nomor_lhp')->orderBy('l.tahun', 'desc')->get();
        return view('forms.formDataRekomendasi', compact('edit', 'lhp', 'temuan'));
    }

    public function save(Request $request)
    {
        if (!session('user') || session('user')->access_type !== 'full') abort(403);
        $request->validate([
            'id' => 'nullable|integer|exists:ptl_level_2,id',
            'id_lhp' => 'required|integer|exists:ptl_level_0,id',
            'id_temuan' => 'required|integer|exists:ptl_level_1,id',
            'no_reff_lhp' => 'nullable|string|max:100', 'no_reff_idt' => 'required|string|max:100',
            'rekomendasi' => 'required|string', 'tagging_temuan' => 'nullable|string|max:300',
        ]);
        $temuan = DB::table('ptl_level_1')->where('id', $request->id_temuan)->first();
        if ((int) $temuan->id_lhp !== (int) $request->id_lhp) {
            return back()->withErrors(['id_temuan' => 'Temuan harus berasal dari LHP yang dipilih.'])->withInput();
        }
        $duplicate = DB::table('ptl_level_2')->where('id_lhp', $request->id_lhp)
            ->where('no_reff_idt', trim($request->no_reff_idt));
        if ($request->id) $duplicate->where('id', '<>', $request->id);
        if ($duplicate->exists()) return back()->withErrors(['no_reff_idt' => 'Nomor referensi IDT sudah digunakan pada LHP tersebut.'])->withInput();

        $savedId = null;
        DB::transaction(function () use ($request, &$savedId) {
            $id = $request->id;
            $row = $id ? DB::table('ptl_level_2')->where('id', $id)->lockForUpdate()->first() : null;
            $values = [
                'id_temuan' => $request->id_temuan, 'id_lhp' => $request->id_lhp,
                'no_reff_lhp' => $request->no_reff_lhp, 'no_reff_idt' => trim($request->no_reff_idt),
                'rekomendasi' => $request->rekomendasi,
                'tagging_temuan' => $request->tagging_temuan ?: 'Teguran',
                'is_setoran' => 'tidak',
                'is_active' => 1,
            ];
            if ($row) {
                $savedId = $id;
                $values['modified_date'] = date('Y-m-d H:i:s');
                $values['modified_user'] = session('user')->name;
                DB::table('ptl_level_2')->where('id', $id)->update($values);
                DB::table('ptl_level_3')->where('id_rekomendasi', $id)->update([
                    'rekomendasi_text' => $values['rekomendasi'],
                ]);
            } else {
                $values['add_date'] = date('Y-m-d H:i:s');
                $values['add_user'] = session('user')->name;
                $savedId = DB::table('ptl_level_2')->insertGetId($values);
            }
            \App\Http\Middleware\ActivityLog::recordAssignment('ptl_level_2', $savedId, (array) $row, $values);
        });
        RecommendationSummary::recalculate($savedId);
        return redirect('/data-rekomendasi')->with('notif', ['type' => 'success', 'notification' => 'Data rekomendasi berhasil disimpan.']);
    }

    public function delete($id)
    {
        if (!session('user') || session('user')->access_type !== 'full') abort(403);
        DB::transaction(function () use ($id) {
            $now = date('Y-m-d H:i:s');
            DB::table('ptl_level_2')->where('id', $id)->update(['is_active' => 0, 'deleted_date' => $now, 'deleted_user' => session('user')->name]);
            $recommendationIds = DB::table('ptl_level_3')->where('id_rekomendasi', $id)->pluck('id');
            DB::table('ptl_level_3')->where('id_rekomendasi', $id)->update(['is_active' => 0, 'deleted_date' => $now, 'deleted_user' => session('user')->name]);
            DB::table('ptl_level_4')->whereIn('id_rekom_satker', $recommendationIds)->update(['is_active' => 0, 'deleted_date' => $now, 'deleted_user' => session('user')->name]);
        });
        return redirect('/data-rekomendasi')->with('notif', ['type' => 'success', 'notification' => 'Data rekomendasi berhasil dinonaktifkan.']);
    }
}
