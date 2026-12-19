<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

/** Imports the semicolon-delimited BPK export into the flat and normalized PTL tables. */
class LhpCsvImporter
{
    private $header = [];
    private $user;

    public function templateHeaders()
    {
        $columns = Schema::getColumnListing('ptl_dump');
        $headers = [];
        foreach ($this->fieldMap() as $column => $label) {
            if (in_array($column, $columns, true)) $headers[] = $label;
        }
        return $headers;
    }

    public function import($path, $user)
    {
        $this->user = $user;
        $existingLhps = DB::table('ptl_level_0')->pluck('id', 'nomor_lhp')->all();
        $handle = fopen($path, 'rb');
        if (!$handle) throw new RuntimeException('File CSV tidak dapat dibaca.');

        $header = fgetcsv($handle, 0, ';', '"');
        if (!$header) { fclose($handle); throw new RuntimeException('File CSV kosong.'); }
        foreach ($header as $index => $name) {
            $name = preg_replace('/\xEF\xBB\xBF/', '', (string) $name);
            $this->header[$this->normalize($name)] = $index;
        }
        foreach (['NO LHP', 'JENIS LHP', 'JENIS TEMUAN', 'REFF LHP', 'REFF IDT', 'TAHUN LHP IHPS', 'TAHUN LHP', 'JUDUL TEMUAN BESAR', 'REKOMENDASI TEMUAN BESAR', 'KODE SATKER'] as $required) {
            if (!array_key_exists($this->normalize($required), $this->header)) {
                fclose($handle);
                throw new RuntimeException('Kolom wajib tidak ditemukan: '.$required.'. Gunakan template CSV SiRekap.');
            }
        }

        $rows = [];
        $skippedLhps = [];
        $line = 1;
        while (($values = fgetcsv($handle, 0, ';', '"')) !== false) {
            $line++;
            if (count($values) < count($header)) continue;
            $row = [];
            foreach ($this->header as $name => $index) {
                $value = isset($values[$index]) ? trim($values[$index]) : '';
                if ($value !== '' && function_exists('mb_check_encoding') && !mb_check_encoding($value, 'UTF-8')) {
                    $value = mb_convert_encoding($value, 'UTF-8', 'Windows-1252');
                }
                $row[$name] = $value;
            }
            $nomor = $this->value($row, 'NO LHP');
            if ($nomor === '' || $this->value($row, 'REFF IDT') === '') continue;
            if (isset($existingLhps[$nomor])) { $skippedLhps[$nomor] = true; continue; }
            $row['_line'] = $line;
            $rows[] = $row;
        }
        fclose($handle);
        if (!$rows) throw new RuntimeException('Tidak ada LHP baru yang dapat diimpor; seluruh nomor LHP pada file sudah terdaftar.');

        return DB::transaction(function () use ($rows, $skippedLhps) {
            $knownLhps = DB::table('ptl_level_0')->pluck('id', 'nomor_lhp')->all();
            $importLhps = [];
            foreach ($rows as $row) $importLhps[$this->value($row, 'NO LHP')] = true;
            // Existing LHPs are left intact when a complete multi-year book is uploaded.
            $newLhps = array_diff_key($importLhps, $knownLhps);
            if (!$newLhps) throw new RuntimeException('Semua nomor LHP pada file sudah ada. Impor dibatalkan karena duplikat.');

            $jenisLhp = DB::table('jenis_lhp')->get()->keyBy(function ($item) { return strtoupper(trim($item->kode)); });
            $jenisTemuan = DB::table('jenis_temuan')->get()->keyBy(function ($item) { return strtoupper(trim($item->kode)); });
            $satkers = DB::table('satker')->get()->keyBy(function ($item) { return trim($item->kode); });
            $statuses = DB::table('status_tl')->get()->keyBy(function ($item) { return strtoupper(trim($item->kode)); });

            $lhpIds = $knownLhps;
            $temuanIds = [];
            $rekomendasiIds = [];
            $satkerIds = [];
            $count = ['lhp' => 0, 'temuan' => 0, 'rekomendasi' => 0, 'satker' => 0];
            $recommendationTotals = [];
            foreach ($rows as $aggregateRow) {
                $aggregateKey = $this->value($aggregateRow, 'NO LHP').'|'.$this->value($aggregateRow, 'REFF IDT');
                if (!isset($recommendationTotals[$aggregateKey])) $recommendationTotals[$aggregateKey] = [0, 0, 0, 0, 0, 0, 0, 0];
                foreach ([
                    'NILAI REKOMENDASI (IDR)', 'NILAI REKOMENDASI (USD)', 'NILAI REKOMENDASI (EURO)', 'NILAI REKOMENDASI (KRW)',
                    'NILAI SS (IDR)', 'NILAI SS (USD)', 'NILAI SS (EURO)', 'NILAI SS (KRW)',
                ] as $i => $label) $recommendationTotals[$aggregateKey][$i] += $this->number($this->value($aggregateRow, $label));
            }
            $now = date('Y-m-d H:i:s');

            foreach ($rows as $row) {
                $nomorLhp = $this->value($row, 'NO LHP');
                if (!isset($newLhps[$nomorLhp])) continue;
                $jenisKode = strtoupper($this->value($row, 'JENIS LHP'));
                if (!isset($jenisLhp[$jenisKode])) throw new RuntimeException('Jenis LHP "'.$jenisKode.'" belum terdaftar (baris '.$row['_line'].').');
                if (!isset($lhpIds[$nomorLhp])) {
                    $lhpIds[$nomorLhp] = DB::table('ptl_level_0')->insertGetId([
                        'id_jenis_lhp' => $jenisLhp[$jenisKode]->id, 'nomor_lhp' => $nomorLhp,
                        'tahun' => substr($this->value($row, 'TAHUN LHP'), 0, 4),
                        'tagging_temuan' => $this->value($row, 'TAGGING TEMUAN'),
                        'description' => $this->value($row, 'JUDUL MATRIKS'), 'is_active' => 1,
                        'add_date' => $now, 'add_user' => $this->user,
                    ]);
                    $count['lhp']++;
                }

                $temuanText = $this->value($row, 'JUDUL TEMUAN BESAR');
                $jenisTemuanKode = strtoupper($this->value($row, 'JENIS TEMUAN'));
                if ($jenisTemuanKode === '') $jenisTemuanKode = 'LAIN-LAIN';
                if (!isset($jenisTemuan[$jenisTemuanKode])) throw new RuntimeException('Jenis temuan "'.$jenisTemuanKode.'" belum terdaftar (baris '.$row['_line'].').');
                $temuanKey = $lhpIds[$nomorLhp].'|'.$jenisTemuanKode.'|'.$temuanText;
                if (!isset($temuanIds[$temuanKey])) {
                    $temuanIds[$temuanKey] = DB::table('ptl_level_1')->insertGetId([
                        'id_lhp' => $lhpIds[$nomorLhp], 'id_jenis_temuan' => $jenisTemuan[$jenisTemuanKode]->id,
                        'no_temuan' => count(array_filter(array_keys($temuanIds), function ($key) use ($lhpIds, $nomorLhp) { return strpos($key, $lhpIds[$nomorLhp].'|') === 0; })) + 1,
                        'temuan' => $temuanText, 'is_active' => 1, 'add_date' => $now, 'add_user' => $this->user,
                    ]);
                    $count['temuan']++;
                }

                $idt = $this->value($row, 'REFF IDT');
                $rekomKey = $lhpIds[$nomorLhp].'|'.$idt;
                if (!isset($rekomendasiIds[$rekomKey])) {
                    $totals = $recommendationTotals[$nomorLhp.'|'.$idt];
                    $rekomendasiIds[$rekomKey] = DB::table('ptl_level_2')->insertGetId([
                        'id_temuan' => $temuanIds[$temuanKey], 'id_lhp' => $lhpIds[$nomorLhp],
                        'no_reff_lhp' => $this->value($row, 'REFF LHP'), 'no_reff_idt' => $idt,
                        'rekomendasi' => $this->value($row, 'REKOMENDASI TEMUAN BESAR'),
                        'rekomendasi_nilai_idr' => $totals[0], 'rekomendasi_nilai_usd' => $totals[1],
                        'rekomendasi_nilai_euro' => $totals[2], 'rekomendasi_nilai_krw' => $totals[3],
                        'nilai_ss_idr' => $totals[4], 'nilai_ss_usd' => $totals[5],
                        'nilai_ss_eu' => $totals[6], 'nilai_ss_krw' => $totals[7],
                        'tagging_temuan' => $this->value($row, 'TAGGING TEMUAN') ?: 'Teguran',
                        'is_setoran' => ($this->number($this->value($row, 'NILAI REKOMENDASI (IDR)')) + $this->number($this->value($row, 'NILAI REKOMENDASI (USD)')) + $this->number($this->value($row, 'NILAI REKOMENDASI (EURO)')) + $this->number($this->value($row, 'NILAI REKOMENDASI (KRW)'))) > 0 ? 'ya' : 'tidak',
                        'is_active' => 1, 'add_date' => $now, 'add_user' => $this->user,
                    ]);
                    $count['rekomendasi']++;
                }

                $satkerKode = $this->value($row, 'KODE SATKER');
                if (!isset($satkers[$satkerKode])) throw new RuntimeException('Kode satker "'.$satkerKode.'" belum terdaftar (baris '.$row['_line'].').');
                $assignKey = $rekomKey.'|'.$satkerKode;
                $dump = $this->dumpValues($row);
                $dumpId = DB::table('ptl_dump')->insertGetId($dump);

                if (!isset($satkerIds[$assignKey])) {
                    $satker = $satkers[$satkerKode];
                    $id3 = DB::table('ptl_level_3')->insertGetId([
                        'id_rekomendasi' => $rekomendasiIds[$rekomKey], 'rekomendasi_text' => $this->value($row, 'REKOMENDASI TEMUAN BESAR'),
                        'nomor_lhp' => $nomorLhp, 'no_reff_lhp' => $this->value($row, 'REFF LHP'), 'no_reff_idt' => $idt,
                        'id_lhp' => $lhpIds[$nomorLhp], 'id_satker' => $satker->id, 'kode_satker' => $satkerKode,
                        'nilai_rekomendasi_idr' => $this->number($this->value($row, 'NILAI REKOMENDASI (IDR)')),
                        'nilai_rekomendasi_usd' => $this->number($this->value($row, 'NILAI REKOMENDASI (USD)')),
                        'nilai_rekomendasi_eu' => $this->number($this->value($row, 'NILAI REKOMENDASI (EURO)')),
                        'nilai_rekomendasi_krw' => $this->number($this->value($row, 'NILAI REKOMENDASI (KRW)')),
                        'nilai_ss_idr' => $this->number($this->value($row, 'NILAI SS (IDR)')),
                        'nilai_ss_usd' => $this->number($this->value($row, 'NILAI SS (USD)')),
                        'nilai_ss_eu' => $this->number($this->value($row, 'NILAI SS (EURO)')),
                        'nilai_ss_krw' => $this->number($this->value($row, 'NILAI SS (KRW)')),
                        'is_setoran' => ($this->number($this->value($row, 'NILAI REKOMENDASI (IDR)')) + $this->number($this->value($row, 'NILAI REKOMENDASI (USD)')) + $this->number($this->value($row, 'NILAI REKOMENDASI (EURO)')) + $this->number($this->value($row, 'NILAI REKOMENDASI (KRW)'))) > 0 ? 'ya' : 'tidak',
                        'tipe_rekomendasi' => 'Non Reguler', 'id_ptl_dump' => $dumpId,
                        'is_active' => 1, 'add_date' => $now, 'add_user' => $this->user,
                    ]);
                    $satkerIds[$assignKey] = $id3;
                    $count['satker']++;

                    $siptlCode = strtoupper($this->value($row, 'STATUS SiPTL')) ?: 'BS';
                    $unorCode = strtoupper($this->value($row, 'STATUS REKOMENDASI UNOR')) ?: 'BS';
                    if (!isset($statuses[$siptlCode]) || !isset($statuses[$unorCode])) throw new RuntimeException('Status SIPTL/UNOR tidak dikenal pada baris '.$row['_line'].'.');
                    $position = $this->value($row, 'STATUS/ POSISI DOKUMEN TINDAK LANJUT REKOMENDASI');
                    $workflow = $position === 'Diproses Satker/ SetUnor' ? 1 : ($position === 'Diproses ITJEN' ? 4 : 5);
                    if ($siptlCode === 'SS') $workflow = 14;
                    $statusSiptlId = $statuses[$siptlCode]->id;
                    $statusUnorId = $statuses[$unorCode]->id;
                    $id4 = DB::table('ptl_level_4')->insertGetId([
                        'id_rekom_satker' => $id3, 'id_lhp' => $lhpIds[$nomorLhp], 'no_urut' => 1,
                        'tanggal_tl' => $now, 'rencana_aksi' => $this->value($row, 'RENCANA AKSI'),
                        'nilai_tl_idr' => $this->number($this->value($row, 'NILAI TOTAL TINDAK LANJUT (IDR)')),
                        'nilai_uki_idr' => $this->number($this->value($row, 'NILAI TINDAK LANJUT BARU (IDR)')),
                        'nilai_itjen_idr' => $this->number($this->value($row, 'NILAI TL BARU DIAJUKAN VERIFIKASI ITJEN (IDR)')),
                        'nilai_unor_idr' => $this->number($this->value($row, 'NILAI MEMADAI (IDR)')),
                        'judul_tl' => $this->value($row, 'Bentuk Tindak Lanjut'), 'uraian_tl' => $this->value($row, 'URAIAN TINDAK LANJUT BPK'),
                        'nilai_ss_idr' => $this->number($this->value($row, 'NILAI SS (IDR)')),
                        'nilai_bs_idr' => $this->number($this->value($row, 'NILAI SISA (IDR)')),
                        'nilai_tl_siptl_idr' => $this->number($this->value($row, 'Nilai TL Per 18 Des 2023')),
                        'status_uki' => ($siptlCode === 'SS' || $unorCode === 'SS' || $position !== 'Diproses Satker/ SetUnor') ? 'MEMADAI' : 'BELUM MEMADAI',
                        'catatan_unor' => ($siptlCode === 'SS' || $unorCode === 'SS' || $position !== 'Diproses Satker/ SetUnor') ? null : $position,
                        'status_itjen' => ($siptlCode === 'SS' || $unorCode === 'SS' || !in_array($position, ['Diproses Satker/ SetUnor', 'Diproses ITJEN'])) ? 'MEMADAI' : 'BELUM MEMADAI',
                        'catatan_itjen' => ($siptlCode === 'SS' || $unorCode === 'SS' || !in_array($position, ['Diproses Satker/ SetUnor', 'Diproses ITJEN'])) ? null : $position,
                        'id_status_siptl' => $statusSiptlId, 'id_status_unor' => $statusUnorId,
                        'tanggal_update_siptl' => $siptlCode === 'SS' ? date('Y-m-d') : null,
                        'workflow_status' => $workflow, 'tl_type' => 'Reguler', 'is_last' => 1, 'is_active' => 1,
                        'add_date' => $now, 'add_user' => $this->user,
                    ]);
                    $this->insertSiptlHistory($id3, $lhpIds[$nomorLhp], $id4, $siptlCode, $unorCode, $statuses, $now);
                }
            }

            $count['lhp_dilewati'] = count($skippedLhps);
            foreach (array_values($rekomendasiIds) as $recommendationId) {
                \App\Services\RecommendationSummary::recalculate($recommendationId);
            }
            return $count;
        }, 3);
    }

    private function insertSiptlHistory($id3, $idLhp, $id4, $siptlCode, $unorCode, $statuses, $now)
    {
        $code = $siptlCode === 'SS' ? $unorCode : $siptlCode;
        $statusId = isset($statuses[$code]) ? $statuses[$code]->id : $statuses[$siptlCode]->id;
        DB::table('ptl_level_4_siptl')->insert([
            'id_rekom_satker' => $id3, 'id_lhp' => $idLhp, 'tanggal_tl' => date('Y-m-d'),
            'nilai_tl_idr' => 0, 'id_status_siptl' => $statusId, 'is_active' => 1,
            'workflow_status' => 5, 'add_date' => $now, 'add_user' => $this->user,
        ]);
    }

    private function dumpValues($row)
    {
        $map = $this->fieldMap();
        $out = [];
        foreach ($map as $column => $label) $out[$column] = $this->value($row, $label);
        foreach (['nilai_rekomendasi_idr','nilai_rekomendasi_usd','nilai_rekomendasi_eu','nilai_rekomendasi_krw','nilai_ss_idr','nilai_ss_usd','nilai_ss_eu','nilai_ss_krw','nilai_tptd_idr','nilai_tptd_usd','nilai_tptd_eu','nilai_tptd_krw','nilai_sisa_idr','nilai_sisa_usd','nilai_sisa_eu','nilai_sisa_krw','nilai_memadai_idr','nilai_memadai_usd','nilai_memadai_eu','nilai_baru_itjen_idr','nilai_baru_itjen_usd','nilai_baru_itjen_eu','nilai_tl_baru_validasi_uki_idr','nilai_tl_baru_validasi_uki_usd','nilai_tl_baru_validasi_uki_eu','nilai_total_tl_idr','nilai_total_tl_usd','nilai_total_tl_eu','nilai_tl_akhir'] as $column) $out[$column] = $this->number($out[$column]);
        $position = $this->value($row, 'STATUS/ POSISI DOKUMEN TINDAK LANJUT REKOMENDASI');
        $out['workflow_status'] = $position === 'Diproses Satker/ SetUnor' ? 1 : ($position === 'Diproses ITJEN' ? 4 : 5);
        if (strtoupper($this->value($row, 'STATUS SiPTL')) === 'SS') $out['workflow_status'] = 14;
        return $out;
    }

    private function fieldMap()
    {
        return [
            'judul_matriks' => 'JUDUL MATRIKS', 'nomor_lhp' => 'NO LHP', 'jenis_lhp' => 'JENIS LHP',
            'jenis_temuan' => 'JENIS TEMUAN', 'no_reff_lhp' => 'REFF LHP', 'no_reff_idt' => 'REFF IDT',
            'tahun_lhp_ips' => 'TAHUN LHP IHPS', 'tahun_lhp' => 'TAHUN LHP', 'judul_temuan_besar' => 'JUDUL TEMUAN BESAR',
            'rekomendasi_temuan_besar' => 'REKOMENDASI TEMUAN BESAR', 'unit_organisasi' => 'UNIT ORGANISASI',
            'satker_lama' => 'SATKER', 'satker_baru' => 'SATKER AKTIF', 'kode_satker_baru' => 'KODE SATKER',
            'balai' => 'BALAI/SATKER', 'prov' => 'PROV', 'nilai_rekomendasi_idr' => 'NILAI REKOMENDASI (IDR)',
            'nilai_rekomendasi_usd' => 'NILAI REKOMENDASI (USD)', 'nilai_rekomendasi_eu' => 'NILAI REKOMENDASI (EURO)',
            'nilai_rekomendasi_krw' => 'NILAI REKOMENDASI (KRW)', 'nilai_ss_idr' => 'NILAI SS (IDR)',
            'nilai_ss_usd' => 'NILAI SS (USD)', 'nilai_ss_eu' => 'NILAI SS (EURO)', 'nilai_ss_krw' => 'NILAI SS (KRW)',
            'nilai_tptd_idr' => 'NILAI TPTD (IDR)', 'nilai_tptd_usd' => 'NILAI TPTD (USD)',
            'nilai_tptd_eu' => 'NILAI TPTD (EURO)', 'nilai_tptd_krw' => 'NILAI TPTD (KRW)',
            'nilai_sisa_idr' => 'NILAI SISA (IDR)', 'nilai_sisa_usd' => 'NILAI SISA (USD)',
            'nilai_sisa_eu' => 'NILAI SISA (EURO)', 'nilai_sisa_krw' => 'NILAI SISA (KRW)',
            'uraian_tl_bpk' => 'URAIAN TINDAK LANJUT BPK', 'status_siptl' => 'STATUS SiPTL',
            'status_unor' => 'STATUS REKOMENDASI UNOR', 'kekurangan_tl_bpk' => 'URAIAN KEKURANGAN TINDAK LANJUT BPK',
            'status_upload_siptl' => 'STATUS UPLOAD SIPTL', 'status_final_siptl' => 'STATUS FINALISASI SiPTL',
            'uraian_kurdok' => 'URAIAN KEKURANGAN DOKUMEN UPLOAD', 'no_permohonan_verifikasi' => 'ID_VERIF',
            'nomor_chv' => 'NO', 'tgl_lhv' => 'TGL LHV', 'uraian_verifkasi' => 'URAIAN VERIFIKASI',
            'nilai_memadai_idr' => 'NILAI MEMADAI (IDR)',
            'nilai_memadai_usd' => 'NILAI MEMADAI (US$)', 'nilai_memadai_eu' => 'NILAI MEMADAI (EURO)',
            'status_verifikasi' => 'STATUS VERIFIKASI OLAH SATKER', 'catatan_belum_memadai' => 'CATATAN BELUM MEMADAI',
            'tl_baru_itjen' => 'TL BARU DIAJUKAN VERIFIKASI ITJEN', 'nilai_baru_itjen_idr' => 'NILAI TL BARU DIAJUKAN VERIFIKASI ITJEN (IDR)',
            'nilai_baru_itjen_usd' => 'NILAI TL BARU DIAJUKAN VERIFIKASI ITJEN (USD)', 'nilai_baru_itjen_eu' => 'NILAI TL BARU DIAJUKAN VERIFIKASI ITJEN (EURO)',
            'tl_baru_validasii_uki' => 'TL BARU DIAJUKAN VALIDASI UKI', 'nilai_tl_baru_validasi_uki_idr' => 'NILAI TINDAK LANJUT BARU (IDR)',
            'nilai_tl_baru_validasi_uki_usd' => 'NILAI TINDAK LANJUT BARU (USD)', 'nilai_tl_baru_validasi_uki_eu' => 'NILAI TINDAK LANJUT BARU (EURO)',
            'nilai_total_tl_idr' => 'NILAI TOTAL TINDAK LANJUT (IDR)', 'nilai_total_tl_usd' => 'NILAI TOTAL TINDAK LANJUT (USD)',
            'nilai_total_tl_eu' => 'NILAI TOTAL TINDAK LANJUT (EURO)', 'status_tindak_lanjut_satker' => 'STATUS TINDAK LANJUT SATKER',
            'sifat_rekomendasi' => 'SIFAT REKOMENDASI', 'tagging_temuan' => 'TAGGING TEMUAN',
            'bentuk_tl' => 'Bentuk Tindak Lanjut', 'rencana_aksi' => 'RENCANA AKSI',
            'status_posisi_dokumen' => 'STATUS/ POSISI DOKUMEN TINDAK LANJUT REKOMENDASI',
            'nilai_tl_akhir' => 'Nilai TL Per 18 Des 2023', 'due_date_renaksi' => 'Pejabat Terkait',
            'klasifkasi_renaksi' => 'Keterangan Paket',
        ];
    }

    private function value($row, $label)
    {
        $key = $this->normalize($label);
        return isset($row[$key]) ? trim((string) $row[$key]) : '';
    }

    private function normalize($text)
    {
        $text = str_replace(["\r", "\n", "\t"], ' ', trim((string) $text));
        $text = preg_replace('/\s+/', ' ', $text);
        return strtoupper(trim($text));
    }

    private function number($value)
    {
        $value = trim((string) $value);
        if ($value === '') return 0;
        $value = str_replace([',', ' '], '', $value);
        return is_numeric($value) ? (float) $value : 0;
    }
}
