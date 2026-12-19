@extends('template.headerblank')
@section('content')
<div class="page-content-tab page-content-popup">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h6 class="page-title text-small">{{ $edit ? 'Ubah' : 'Tambah' }} {{ $master === 'bank' ? 'Bank Setoran' : 'Struktur Jabatan' }}</h6>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif
                <form action="{{ url('master/'.$master.'/save') }}" method="POST" id="form-entry">
                    @csrf
                    @if($edit)
                        <input type="hidden" name="id" value="{{ $edit->id }}">
                    @endif
                    <div class="row mb-3">
                        @if($master === 'bank')
                            <div class="col-md-3 mt-2">
                                <label class="form-label" for="kode">Kode Bank *</label>
                                <input class="form-control" id="kode" name="kode" maxlength="20" required
                                    value="{{ $edit ? $edit->kode : old('kode') }}" {{ $edit ? 'readonly' : '' }}>
                            </div>
                            <div class="col-md-9 mt-2">
                                <label class="form-label" for="nama">Nama Bank *</label>
                                <input class="form-control" id="nama" name="nama" maxlength="100" required value="{{ old('nama', $edit->nama ?? '') }}">
                            </div>
                        @else
                            <div class="col-12 mt-2">
                                <label class="form-label" for="jabatan">Nama Jabatan *</label>
                                <input class="form-control" id="jabatan" name="jabatan" maxlength="300" required value="{{ old('jabatan', $edit->jabatan ?? '') }}">
                            </div>
                            <div class="col-12 mt-2">
                                <label class="form-label" for="description">Deskripsi</label>
                                <textarea class="form-control" id="description" name="description" maxlength="10000" rows="4">{{ old('description', $edit->desccription ?? '') }}</textarea>
                            </div>
                        @endif
                    </div>
                    <div class="button-items">
                        <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-save"></i> Simpan</button>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="window.parent.$('#modal-iframe').iziModal('close')">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
