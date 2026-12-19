<?php

namespace App\Http\Controllers;

use App\Services\LhpCsvImporter;
use App\Services\LhpExcelWorkbook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class ImportLHPController extends Controller
{
    public function index()
    {
        $this->authorizeImport();
        return view('import.importLHP');
    }

    public function template(LhpExcelWorkbook $workbook, LhpCsvImporter $importer)
    {
        $this->authorizeImport();
        $path = $workbook->template($importer->templateHeaders());
        return response()->download($path, 'Template Import LHP.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    public function preview(Request $request, LhpExcelWorkbook $workbook, LhpCsvImporter $importer)
    {
        $this->authorizeImport();
        $request->validate(['file_excel' => 'required|file|mimes:xlsx|max:51200']);
        try {
            $file = $request->file('file_excel');
            $parsed = $workbook->read($file->getRealPath());
            $this->validateHeaders($parsed['headers'], $importer->templateHeaders());
            if (!$parsed['rows']) throw new RuntimeException('File tidak berisi baris data.');
            $token = (string) Str::uuid();
            $directory = storage_path('app/import-lhp');
            if (!is_dir($directory)) mkdir($directory, 0750, true);
            $file->move($directory, $token.'.xlsx');
            session()->put('lhp_import_token', $token);
            $headers = $parsed['headers'];
            $previewRows = array_slice($parsed['rows'], 0, 100);
            return view('import.importLHP', [
                'preview' => ['headers' => $headers, 'rows' => $previewRows, 'total' => count($parsed['rows']), 'shown' => count($previewRows)],
                'token' => $token,
            ]);
        } catch (\Exception $exception) {
            return redirect('/import-lhp')->with('notif', ['type' => 'error', 'notification' => 'File Excel tidak bisa diproses: '.$exception->getMessage()]);
        }
    }

    public function process(Request $request, LhpExcelWorkbook $workbook, LhpCsvImporter $importer)
    {
        $this->authorizeImport();
        $request->validate(['token' => 'required|uuid']);
        $expected = (string) session('lhp_import_token');
        $token = (string) $request->input('token');
        if (!$expected || !hash_equals($expected, $token)) abort(419, 'Sesi konfirmasi impor sudah kedaluwarsa. Upload ulang file Excel.');
        $path = storage_path('app/import-lhp/'.$token.'.xlsx');
        if (!is_file($path) || filemtime($path) < time() - 7200) abort(404, 'File konfirmasi sudah kedaluwarsa. Upload ulang file Excel.');

        $csvPath = tempnam(sys_get_temp_dir(), 'lhp-import-');
        try {
            $parsed = $workbook->read($path);
            $this->validateHeaders($parsed['headers'], $importer->templateHeaders());
            $handle = fopen($csvPath, 'wb');
            fputcsv($handle, $parsed['headers'], ';', '"');
            foreach ($parsed['rows'] as $row) fputcsv($handle, array_pad($row, count($parsed['headers']), ''), ';', '"');
            fclose($handle);
            $result = $importer->import($csvPath, session('user')->name);
            session()->forget('lhp_import_token');
            @unlink($path);
            session()->flash('notif', ['type' => 'success', 'notification' => 'Impor selesai: '.$result['lhp'].' LHP, '.$result['temuan'].' temuan, '.$result['rekomendasi'].' rekomendasi, '.$result['satker'].' penugasan satker. '.$result['lhp_dilewati'].' LHP lama dilewati.']);
            return redirect('/import-lhp');
        } catch (\Exception $exception) {
            session()->flash('notif', ['type' => 'error', 'notification' => 'Impor dibatalkan: '.$exception->getMessage()]);
            return redirect('/import-lhp');
        } finally {
            if (is_file($csvPath)) @unlink($csvPath);
        }
    }

    private function validateHeaders(array $headers, array $allowedHeaders)
    {
        $normalize = function ($value) { return strtoupper(trim(preg_replace('/\s+/', ' ', str_replace(["\r", "\n", "\t"], ' ', preg_replace('/^\xEF\xBB\xBF/', '', (string) $value))))); };
        $available = array_map($normalize, $headers);
        $allowed = array_map($normalize, $allowedHeaders);
        foreach ($available as $header) {
            if ($header !== '' && !in_array($header, $allowed, true)) throw new RuntimeException('Kolom "'.$header.'" tidak dipetakan ke ptl_dump. Hapus kolom tersebut atau unduh template terbaru.');
        }
        foreach (['NO LHP', 'JENIS LHP', 'JENIS TEMUAN', 'REFF LHP', 'REFF IDT', 'TAHUN LHP IHPS', 'TAHUN LHP', 'JUDUL TEMUAN BESAR', 'REKOMENDASI TEMUAN BESAR', 'KODE SATKER'] as $required) {
            if (!in_array($normalize($required), $available, true)) throw new RuntimeException('Kolom wajib tidak ditemukan: '.$required.'. Unduh dan gunakan template Excel SiRekap.');
        }
    }

    private function authorizeImport()
    {
        if (!session('user') || session('user')->access_type !== 'full') abort(403);
    }
}
