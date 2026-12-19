<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;

class ActivityLog
{
    private const MENUS = [
        '/' => 'Dashboard', 'home' => 'Dashboard', 'module1' => 'Module 1',
        'module2' => 'Module 2', 'show-list-2' => 'Module 1', 'show-list' => 'Module 2',
        'tl' => 'Module 2', 'update-siptl' => 'Module 1', 'log-access' => 'Access Log',
        'utilitas-user' => 'Registrasi User', 'utilitas-user-ganpass' => 'Ganti Password',
        'utilitas-user-savepassword' => 'Ganti Password', 'db-backup' => 'Backup Database',
        'bank' => 'Bank Setoran', 'jabatan' => 'Struktur Jabatan', 'login' => 'Login',
        'authenticate' => 'Login', 'logout' => 'Logout', 'itjen' => 'Inspektorat Jenderal',
        'unor' => 'Unit Organisasi', 'satker' => 'Satuan Kerja', 'jenis-lhp' => 'Jenis LHP',
        'status-tl' => 'Status TL', 'data-lhp' => 'Data LHP', 'import-lhp' => 'Import LHP',
        'report-rekap-rekomendasi' => 'Rekap Rekomendasi', 'report-rekap-siptl' => 'Rekap SIPTL',
        'report-rekap-status' => 'Rekap UNOR', 'report-rekap-status-satker' => 'Rincian UNOR',
        'inquiry' => 'Pencarian Data', 'inquiry-irisan' => 'Laporan Tunggal & Irisan',
        'irisan-display' => 'Laporan Tunggal & Irisan', 'siptl' => 'Rekap SIPTL',
        'delete-setoran' => 'Module 2', 'plot-rekom-satker' => 'Plot Rekomendasi Satker',
    ];

    private const ACTIONS = [
        'login'=>'Masuk', 'logout'=>'Keluar', 'add_data'=>'Tambah data',
        'edit_data'=>'Ubah data', 'delete_data'=>'Hapus data', 'change_password'=>'Ubah kata sandi',
    ];

    public static function menu($route)
    {
        $parts = explode('/', $route->uri());
        $key = $parts[0] ?: '/';
        if ($key === 'master') {
            $key = $route->parameter('master');
        } elseif ($key === 'report') {
            $key = $parts[1] ?? 'report';
        }
        $key = preg_replace('/-(save|form|delete)$/', '', $key);
        return self::MENUS[$key] ?? ucwords(str_replace('-', ' ', $key));
    }

    public function handle($request, Closure $next)
    {
        $route = $request->route();
        $uri = $route->uri();
        if (in_array($uri, ['check-session','reload-captcha','search-noreff',
            'report-rekap-status-dashboard','captcha-test','captcha-verify'], true)
            || str_contains($uri, 'checkexist') || ($uri === 'log-access' && $request->ajax())) {
            return $next($request);
        }

        $user = $request->user();
        if (!$user && !($request->isMethod('POST') && in_array($uri, ['login','authenticate'], true))) {
            return $next($request);
        }

        $this->actor($request, $user);
        $request->attributes->set('audit_menu', self::menu($route));
        // Only collect approved business fields. Never store the request body or credentials.
        foreach (['created'=>'add_data','updated'=>'edit_data','deleted'=>'delete_data'] as $event=>$action) {
            Event::listen('eloquent.'.$event.': *', function ($name, $args) use ($request, $action) {
                if (request() !== $request) {
                    return;
                }
                $model = $args[0];
                $table = $model->getTable();
                if (in_array($table, ['audit_trail','sessions','password_resets'], true)) {
                    return;
                }
                $rows = $request->attributes->get('audit_rows', []);
                if (count($rows) >= 100) {
                    $request->attributes->set('audit_bulk', true);
                    return;
                }
                $old = $new = [];
                $allowed = $table === 'users' ? ['name','user_level','status','access_type'] :
                    ['nama','kode','jabatan','desccription','description','nomor_lhp','no_reff_lhp','temuan','status_posisi_dokumen','id_satker','is_active','skema_tl','id_bank','workflow_status',
                     'id_status_siptl','id_status_unor','posisi_tl','no_reff_idt','tahun'];
                if ($action === 'edit_data' && array_key_exists('is_active', $model->getChanges())
                    && (string) $model->is_active === '0') {
                    $action = 'delete_data';
                }
                $fields = $action === 'edit_data' ? $model->getChanges() : $model->getAttributes();
                foreach ($fields as $field=>$val) {
                    if (!in_array($field, $allowed, true) && !preg_match('/^nilai_[a-z_]+$/D', $field)) {
                        continue;
                    }
                    $label = ['desccription'=>'deskripsi','description'=>'deskripsi','is_active'=>'aktif',
                        'name'=>'nama pengguna','user_level'=>'jenis pengguna'][$field] ?? str_replace('_', ' ', $field);
                    if (in_array($field, ['id_status_siptl','id_status_unor'],true)) {
                        $statuses = [0=>'PROSES',1=>'BS',2=>'BT',3=>'SS',4=>'TPTD'];
                        $label = $field === 'id_status_siptl' ? 'Status SIPTL' : 'Status UNOR';
                        $val = $statuses[$val] ?? $val;
                    }
                    if ($action !== 'add_data') {
                        $prior = $model->getRawOriginal($field);
                        $old[$label] = in_array($field,['id_status_siptl','id_status_unor'],true) ? ($statuses[$prior] ?? $prior) : $prior;
                    }
                    if ($action !== 'delete_data') {
                        $new[$label] = $val;
                    }
                }
                if (($new['is active'] ?? null) === 0) {
                    $action = 'delete_data';
                }
                $id = $model->getKey();
                $key = $model->no_reff_idt ?? $model->nomor_lhp ?? $model->kode ?? $model->jabatan ?? $model->nama ?? null;
                if ($table === 'users') {
                    $key = $model->name;
                }
                $rows[] = [$action,$table,is_numeric($id) ? $id : null,$old,$new,$key];
                $request->attributes->set('audit_rows', $rows);
            });
        }
        $previousError = session('errors');
        $previousNotif = session('notif');
        $response = $next($request);
        if (!$user) {
            $this->actor($request, $request->user());
        }
        $request->attributes->set('audit_error', (session('notif.type') === 'error' && session('notif') !== $previousNotif)
            || (session()->has('errors') && session('errors') !== $previousError));
        return $response;
    }

    // Query Builder does not trigger Eloquent model events.
    public static function recordAssignment($table, $id, $before, $after)
    {
        $attributes = request()->attributes;
        $rows = $attributes->get('audit_rows', []);
        $fields = ['no_reff_idt','no_reff_lhp','id_temuan','id_satker','kode_satker',
            'rekomendasi','tagging_temuan','status_posisi_dokumen','is_setoran'];
        $old = $new = [];
        foreach ($after as $key=>$value) {
            if (!in_array($key, $fields, true) && !preg_match('/^nilai_(ss|rekomendasi)_(idr|usd|eu|krw)$/D', $key)) {
                continue;
            }
            $prior = $before[$key] ?? null;
            if ($before && (string) $prior === (string) $value) {
                continue;
            }
            $label = str_replace('_', ' ', $key);
            if ($before) {
                $old[$label] = $prior;
            }
            $new[$label] = $value;
        }
        $rows[] = [$before ? 'edit_data' : 'add_data', $table, $id, $old, $new, $after['no_reff_idt'] ?? null];
        $attributes->set('audit_rows', $rows);
    }

    private function actor($request, $user)
    {
        if (!$user) {
            return;
        }
        $unit = session('unor_login') ?? session('uki_login') ?? session('itjen_login');
        $request->attributes->set('audit_actor', [
            'actor_id'=>$user->id, 'user_name'=>mb_substr($user->name,0,100),
            'unit_name'=>mb_substr($unit->singkatan ?? $unit->nama ?? ([1=>'Admin',2=>'UNOR',3=>'UKI',4=>'ITJEN'][$user->user_level] ?? 'Pengguna'),0,150),
            'tahun_anggaran'=>session('config')->tahun ?? date('Y'),
            'ip_address'=>$request->ip(), 'log_time'=>now()->toDateTimeString(),
        ]);
    }

    private static function summary($fields)
    {
        $list = [];
        foreach ($fields as $name=>$value) {
            $list[] = ucfirst($name).' = '.mb_substr(strip_tags((string) ($value ?? '—')),0,4000);
        }
        return mb_substr(implode(', ', $list),0,15000);
    }

    public function terminate($request, $response)
    {
        $attr = $request->attributes;
        $actor = $attr->get('audit_actor');
        if (!$actor || $attr->get('audit_done')) {
            return;
        }
        $attr->set('audit_done', true);
        try {
            $route = $request->route();
            $uri = $route->uri();
            $failed = $response->getStatusCode() >= 400 || $attr->get('audit_error');
            $hint = $attr->get('audit_hint',[null,null,null]);
            $rows = $attr->get('audit_rows', []);
            $extra = $attr->get('audit_client');
            $reference = $attr->get('audit_ref');
            $menu = $attr->get('audit_menu');
            $result = $failed ? 'Tidak berhasil' : 'Berhasil';
            $action = $request->isMethod('GET') ? 'Buka menu' : 'Kirim formulir';
            if (str_contains($uri,'delete')) {
                $action = 'Hapus data';
            } elseif (str_contains($uri,'/process') || str_ends_with($uri,'-import')) {
                $action = 'Impor data';
            } elseif (str_contains($uri,'-form') || str_contains($uri,'/form')) {
                $action = 'Buka formulir';
            } elseif (str_starts_with($uri,'show-list')) {
                $action = 'Lihat rincian';
            } elseif (str_contains($uri,'print-')) {
                $action = 'Cetak';
            } elseif (str_contains($uri,'password')) {
                $action = 'Ubah kata sandi';
            }
            if ($extra) {
                [$menu,$action] = $extra;
                $result = 'Permintaan dari tampilan';
            }
            if (!$rows || $failed || $attr->get('audit_bulk')) {
                $rows = [[$hint[0],$hint[1],$hint[2],[],[]]];
                if ($attr->get('audit_bulk')) {
                    $result .= ' (ringkasan proses massal)';
                }
            }
            $records = [];
            foreach ($rows as $row) {
                [$type,$table,$id,$before,$after] = $row;
                $key = $reference ?: ($row[5] ?? '');
                if ($hint[0] && (!$type || $hint[0] === 'change_password')) {
                    $type = $hint[0];
                }
                $label = self::ACTIONS[$type] ?? $action;
                if ($request->ajax() && $request->has('draw') && !$type && $action === 'Buka menu') {
                    $label = 'Baca tabel';
                }
                if (in_array($action,['Impor data','Ubah kata sandi'],true)) {
                    $label = $action;
                }
                $record = is_numeric($id) ? $id : $route->parameter('id');
                $ref = trim((is_numeric($record) ? 'ID '.$record.' ' : '').strip_tags((string) $key));
                $verb = ['add_data'=>'menambah','edit_data'=>'mengubah','delete_data'=>'menghapus'][$type] ?? null;
                $detail = $result;
                if ($verb && !$failed) {
                    $detail = $actor['user_name'].' '.$verb.' data '.($ref ?: '').' di '.$menu;
                }
                $records[] = $actor + [
                    'menu_name'=>mb_substr($menu,0,120), 'activity'=>$label,
                    'reference_no'=>mb_substr($ref,0,150),
                    'access_type'=>isset(self::ACTIONS[$type]) ? $type : null,
                    'write_table'=>$table, 'index_record'=>is_numeric($record) ? $record : null,
                    'before_value'=>self::summary($before),'after_value'=>self::summary($after),
                    'description'=>mb_substr($detail,0,255),
                    'login_time'=>$label === 'Masuk' ? $actor['log_time'] : null,
                    'logout_time'=>$label === 'Keluar' ? $actor['log_time'] : null,
                ];
            }
            DB::table('audit_trail')->insert($records);
        } catch (\Throwable $exception) {
            Log::error('Penyimpanan Access Log gagal', ['code'=>$exception->getCode(),'class'=>get_class($exception)]);
        }
    }
}
