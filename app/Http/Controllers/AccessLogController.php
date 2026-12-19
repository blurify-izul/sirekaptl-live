<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DataTables;

class AccessLogController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->ajax()) {
            return view('grid.gridLogAccess');
        }
        $request->validate([
            'start_date'=>'nullable|date_format:Y-m-d',
            'end_date'=>'nullable|date_format:Y-m-d',
        ]);
        $logs = DB::table('audit_trail')->select([
            'id','log_time','user_name','unit_name','menu_name','activity',
            'reference_no','before_value','after_value','description','ip_address',
        ])->where('tahun_anggaran', session('config')->tahun ?? date('Y'));
        if ($request->input('activity') === 'crud') {
            $logs->whereIn('access_type', ['add_data','edit_data','delete_data']);
        } elseif (in_array($request->input('activity'), ['add_data','edit_data','delete_data'], true)) {
            $logs->where('access_type', $request->input('activity'));
        }
        if ($request->filled('start_date')) {
            $logs->where('log_time', '>=', $request->start_date.' 00:00:00');
        }
        if ($request->filled('end_date')) {
            $logs->where('log_time', '<=', $request->end_date.' 23:59:59');
        }
        return DataTables::of($logs)->escapeColumns()->addIndexColumn()->make(true);
    }

    public function action(Request $request)
    {
        $request->validate(['action'=>'required|in:print,excel']);
        $menu = decrypt($request->input('page'));
        abort_unless(is_string($menu), 422);
        $request->attributes->set('audit_client', [$menu, $request->action === 'print' ? 'Cetak' : 'Ekspor Excel']);
        return response()->noContent();
    }
}
