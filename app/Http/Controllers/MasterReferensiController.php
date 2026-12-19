<?php

namespace App\Http\Controllers;

use App\Entity\Bank;
use App\Entity\Jabatan;
use App\Helpers\GlobalVars;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use DataTables;

class MasterReferensiController extends Controller
{
    private function active($master)
    {
        return ($master === 'bank' ? Bank::query() : Jabatan::query())->where('is_active', 1);
    }

    public function index(Request $request, $master)
    {
        if ($request->ajax()) {
            $fields = $master === 'bank' ? ['id', 'kode', 'nama'] : ['id', 'jabatan', 'desccription'];
            return DataTables::of($this->active($master)->select($fields))->escapeColumns()->make(true);
        }

        return view('grid.gridReferensi', compact('master'));
    }

    public function form($master, $id = null)
    {
        $edit = $id === null ? null : $this->active($master)->findOrFail($id);
        return view('forms.formReferensi', compact('master', 'edit'));
    }

    public function save(Request $request, $master)
    {
        $id = $request->input('id');
        $rules = ['id' => 'nullable|integer|min:1'];
        if ($master === 'bank') {
            $rules['nama'] = 'required|string|max:100';
            if ($id === null) {
                $rules['kode'] = ['required', 'string', 'max:20', Rule::unique('bank', 'kode')->where('is_active', 1)];
            }
        } else {
            $unique = Rule::unique('jabatan', 'jabatan')->where('is_active', 1);
            if (is_numeric($id)) {
                $unique->ignore((int) $id);
            }
            $rules['jabatan'] = ['required', 'string', 'max:300', $unique];
            $rules['description'] = 'nullable|string|max:10000';
        }
        $values = $request->validate($rules, [
            'required' => 'Kolom :attribute wajib diisi.',
            'unique' => ':attribute sudah digunakan.',
            'max' => 'Panjang :attribute maksimal :max karakter.',
        ]);

        DB::transaction(function () use ($master, $id, $values, $request) {
            $item = $id === null ? $this->active($master)->newModelInstance()
                : $this->active($master)->lockForUpdate()->findOrFail($id);
            if ($master === 'bank') {
                if ($id === null) {
                    $item->kode = $values['kode'];
                }
                $item->nama = $values['nama'];
            } else {
                $item->jabatan = $values['jabatan'];
                // The existing database uses this spelling.
                $item->desccription = $values['description'] ?? null;
            }

            $prefix = $id === null ? 'add' : 'modified';
            $item->is_active = 1;
            $item->{$prefix.'_user'} = $request->user()->name;
            $item->{$prefix.'_date'} = now();
            $item->save();
            GlobalVars::writeLog($id === null ? 'add_data' : 'edit_data', $master, 'id', $item->id);
        });

        return redirect("master/$master/form")->with('notif', [
            'type' => 'success', 'notification' => 'Data berhasil disimpan.',
        ]);
    }

    public function delete($master, $id)
    {
        DB::transaction(function () use ($master, $id) {
            $item = $this->active($master)->lockForUpdate()->findOrFail($id);
            $used = $master === 'bank'
                ? (DB::table('ptl_level_4_setoran')->where('id_bank', $id)->exists()
                    || DB::table('ptl_level_4')->where('id_bank_setoran', $id)->exists())
                : DB::table('ptl_level_4_pic')->where('id_jabatan', $id)->exists();
            if ($used) {
                throw ValidationException::withMessages(['id' => 'Data masih digunakan dalam tindak lanjut dan tidak dapat dihapus.']);
            }
            $item->is_active = 0;
            $item->deleted_date = now();
            $item->deleted_user = auth()->user()->name;
            $item->save();
            GlobalVars::writeLog('delete_data', $master, 'id', $item->id);
        });

        return redirect("master/$master")->with('notif', [
            'type' => 'success', 'notification' => 'Data berhasil dihapus.',
        ]);
    }
}
