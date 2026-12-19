@extends('template.headerblank')
@section('content')
<div class="page-content-tab page-content-popup"><div class="container-fluid"><div class="row mt-2"><div class="col-12"><div class="card">
    <div class="card-header"><h6 class="page-title text-small">{{ $edit ? 'Edit' : 'Pengisian' }} Plot Rekomendasi Satker</h6></div>
    <div class="card-body">
        @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
        <form action="{{url('/plot-rekom-satker-save')}}" method="POST" id="form-entry">@csrf<input type="hidden" name="id" value="{{$edit->id ?? ''}}">
            @if($edit)
                <input type="hidden" name="id_lhp" value="{{$edit->id_lhp}}"><input type="hidden" name="id_rekomendasi" value="{{$edit->id_rekomendasi}}">
                <div class="row"><div class="col-md-6 mb-2"><label class="form-label">Nomor LHP</label><input class="form-control" readonly value="{{$edit->nomor_lhp}}"></div><div class="col-md-6 mb-2"><label class="form-label">Nomor Referensi IDT</label><input class="form-control" readonly value="{{$edit->no_reff_idt}}"></div><div class="col-12 mb-2"><label class="form-label">Rekomendasi</label><textarea class="form-control" readonly rows="3">{{$edit->rekomendasi}}</textarea></div></div>
            @else
                <div class="row"><div class="col-md-6 mb-2"><label class="form-label">Pilih LHP *</label><select class="form-select" name="id_lhp" id="id_lhp" required><option value="">Pilih LHP</option>@foreach($lhp as $item)<option value="{{$item->id}}" @if(old('id_lhp')==$item->id) selected @endif>{{$item->nomor_lhp}} ({{$item->tahun}})</option>@endforeach</select></div>
                    <div class="col-md-6 mb-2"><label class="form-label">Pilih Rekomendasi *</label><select class="form-select" name="id_rekomendasi" id="id_rekomendasi" required><option value="">Pilih rekomendasi</option>@foreach($rekomendasi as $item)<option data-lhp="{{$item->id_lhp}}" value="{{$item->id}}" @if(old('id_rekomendasi')==$item->id) selected @endif>{{$item->nomor_lhp}} | {{$item->no_reff_idt}} | {{\Illuminate\Support\Str::limit(strip_tags($item->rekomendasi),100)}}</option>@endforeach</select></div></div>
            @endif
            <div class="row">
                <div class="col-md-6 mb-2">
                    <label class="form-label" for="status_posisi_dokumen">Posisi TL</label>
                    @php($selectedPosition = old('status_posisi_dokumen', $edit ? $edit->status_posisi_dokumen : $posisiTl[0]))
                    <select class="form-select" name="status_posisi_dokumen" id="status_posisi_dokumen">
                        <option value="">Pilih posisi TL</option>
                        @foreach($posisiTl as $position)
                            <option value="{{ $position }}" @if($selectedPosition === $position) selected @endif>{{ $position }}</option>
                        @endforeach
                    </select>
                    @if($edit && $edit->status_posisi_dokumen && !in_array($edit->status_posisi_dokumen, $posisiTl, true))
                        <div class="form-text">Posisi dari data lama: {{ $edit->status_posisi_dokumen }}</div>
                    @endif
                </div>
                <div class="col-12 mt-2"><h6>Alokasi Nilai Rekomendasi per Satker</h6></div>
                <div class="col-md-3 mb-2"><label class="form-label">Nilai Rekomendasi IDR</label><input class="form-control" type="number" min="0" step="0.01" name="nilai_rekomendasi_idr" value="{{old('nilai_rekomendasi_idr',$edit->nilai_rekomendasi_idr ?? 0)}}"></div>
                <div class="col-md-3 mb-2"><label class="form-label">Nilai Rekomendasi USD</label><input class="form-control" type="number" min="0" step="0.01" name="nilai_rekomendasi_usd" value="{{old('nilai_rekomendasi_usd',$edit->nilai_rekomendasi_usd ?? 0)}}"></div>
                <div class="col-md-3 mb-2"><label class="form-label">Nilai Rekomendasi EURO</label><input class="form-control" type="number" min="0" step="0.01" name="nilai_rekomendasi_eu" value="{{old('nilai_rekomendasi_eu',$edit->nilai_rekomendasi_eu ?? 0)}}"></div>
                <div class="col-md-3 mb-2"><label class="form-label">Nilai Rekomendasi KRW</label><input class="form-control" type="number" min="0" step="0.01" name="nilai_rekomendasi_krw" value="{{old('nilai_rekomendasi_krw',$edit->nilai_rekomendasi_krw ?? 0)}}"></div>
                <div class="col-12 mt-2"><h6>Nilai Sudah Sesuai per Satker</h6></div>
                <div class="col-md-3 mb-2"><label class="form-label">Nilai SS IDR</label><input class="form-control" type="number" min="0" step="0.01" name="nilai_ss_idr" value="{{old('nilai_ss_idr',$edit->nilai_ss_idr ?? 0)}}"></div>
                <div class="col-md-3 mb-2"><label class="form-label">Nilai SS USD</label><input class="form-control" type="number" min="0" step="0.01" name="nilai_ss_usd" value="{{old('nilai_ss_usd',$edit->nilai_ss_usd ?? 0)}}"></div>
                <div class="col-md-3 mb-2"><label class="form-label">Nilai SS EURO</label><input class="form-control" type="number" min="0" step="0.01" name="nilai_ss_eu" value="{{old('nilai_ss_eu',$edit->nilai_ss_eu ?? 0)}}"></div>
                <div class="col-md-3 mb-2"><label class="form-label">Nilai SS KRW</label><input class="form-control" type="number" min="0" step="0.01" name="nilai_ss_krw" value="{{old('nilai_ss_krw',$edit->nilai_ss_krw ?? 0)}}"></div>
                <div class="col-12 mb-2"><label class="form-label">Satker Penanggung Jawab *</label><select class="form-select" name="id_satker" required><option value="">Pilih satker (ITJEN / UNOR / Satker)</option>@foreach($satker as $item)<option value="{{$item->id}}" @if(old('id_satker',$edit->id_satker ?? '')==$item->id) selected @endif>{{$item->nama_itjen}} / {{$item->nama_unor}} / {{$item->kode}} - {{$item->nama}}</option>@endforeach</select></div>
            </div>
            <div class="mt-3"><button class="btn btn-primary btn-sm" type="submit"><i class="fa fa-save"></i> Save</button> <button class="btn btn-secondary btn-sm" type="button" onclick="window.parent.$('#modal-iframe').iziModal('close');"><i class="ti ti-circle-x"></i> Cancel</button></div>
        </form>
    </div>
</div></div></div></div>
<script src="{{asset('assets')}}/js/jquery.validate.min.js"></script><script>
$(function(){
    $('#form-entry').validate({errorClass:'help-inline',errorElement:'span'});
    function filterRekomendasi(){var lhp=$('#id_lhp').val();$('#id_rekomendasi option').each(function(){var o=$(this);if(!o.val())return;o.prop('hidden',!!lhp && o.data('lhp')!=lhp);});if($('#id_rekomendasi option:selected').prop('hidden'))$('#id_rekomendasi').val('');}
    $('#id_lhp').on('change',filterRekomendasi);filterRekomendasi();
});
</script>
@endsection
