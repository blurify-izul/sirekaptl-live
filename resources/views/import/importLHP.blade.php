@extends('template.header')
@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="page-title-box"><div class="float-end"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ url('/data-lhp') }}">LHP</a></li><li class="breadcrumb-item active">Import LHP</li></ol></div><h4>Import LHP</h4></div>
    </div>
</div>
<div class="row"><div class="col-12">
    <div class="card"><div class="card-header"><h5 class="mb-0">Upload buku LHP Excel</h5></div><div class="card-body">
        <p class="text-muted">Unduh template, isi data sesuai kolom yang tersedia, lalu unggah kembali dalam format Excel <strong>.xlsx</strong>. Baris yang berisi LHP lama akan dilewati. Data baru belum masuk database sebelum tombol <strong>Proses Impor</strong> ditekan pada konfirmasi.</p>
        <div class="d-flex gap-2 mb-4"><a class="btn btn-outline-success btn-sm" href="{{ url('/import-lhp/template') }}"><i class="ti ti-download"></i> Unduh Template Excel</a></div>
        <form action="{{ url('/import-lhp/preview') }}" method="POST" enctype="multipart/form-data" class="border rounded p-3 bg-light">
            @csrf
            <label class="form-label" for="file_excel">Pilih file Excel LHP (.xlsx)</label>
            <div class="d-flex gap-2 align-items-center flex-wrap">
                <input class="form-control" style="max-width:480px" type="file" id="file_excel" name="file_excel" accept=".xlsx,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" required>
                <button class="btn btn-primary btn-sm" type="submit"><i class="ti ti-eye"></i> Upload &amp; Tinjau</button>
            </div>
            <small class="text-muted d-block mt-2">Batas ukuran file 50 MB. Format .xls lama tidak didukung; simpan workbook sebagai .xlsx terlebih dahulu.</small>
            @error('file_excel')<div class="text-danger mt-2">{{ $message }}</div>@enderror
        </form>
    </div></div>
</div></div>

@if(isset($preview))
<div id="lhp-preview-modal" class="p-3">
    <div class="alert alert-info">Ditemukan <strong>{{ number_format($preview['total'], 0, ',', '.') }}</strong> baris data. Berikut pratinjau {{ $preview['shown'] }} baris pertama. Pastikan isinya benar sebelum melanjutkan.</div>
    <div class="table-responsive" style="max-height:55vh; overflow:auto">
        <table class="table table-sm table-bordered table-striped" style="font-size:11px; white-space:nowrap">
            <thead class="table-light"><tr>@foreach($preview['headers'] as $header)<th>{{ $header }}</th>@endforeach</tr></thead>
            <tbody>@foreach($preview['rows'] as $row)<tr>@foreach($preview['headers'] as $index => $header)<td>{{ $row[$index] ?? '' }}</td>@endforeach</tr>@endforeach</tbody>
        </table>
    </div>
    @if($preview['total'] > $preview['shown'])<p class="text-muted">Pratinjau dibatasi pada 100 baris pertama; seluruh {{ number_format($preview['total'], 0, ',', '.') }} baris akan diproses.</p>@endif
    <div class="d-flex justify-content-end gap-2 mt-3">
        <button type="button" class="btn btn-outline-secondary" id="cancel-lhp-import">Batal</button>
        <form action="{{ url('/import-lhp/process') }}" method="POST" id="process-lhp-form">@csrf<input type="hidden" name="token" value="{{ $token }}"><button type="submit" class="btn btn-success"><i class="ti ti-database-import"></i> Proses Impor</button></form>
    </div>
</div>
<script>
$(function () {
    $('#lhp-preview-modal').iziModal({title: 'Konfirmasi Impor LHP', subtitle: 'Periksa data unggahan sebelum disimpan', width: '95%', radius: 4, padding: 10, zindex: 2000});
    $('#lhp-preview-modal').iziModal('open');
    $('#cancel-lhp-import').on('click', function () { $('#lhp-preview-modal').iziModal('close'); });
    $('#process-lhp-form').on('submit', function () { $(this).find('button[type=submit]').prop('disabled', true).text('Memproses...'); });
});
</script>
@endif
@endsection
