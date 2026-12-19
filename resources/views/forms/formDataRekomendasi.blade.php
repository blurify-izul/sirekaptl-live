@extends('template.headerblank')
@section('content')
<div class="page-content-tab page-content-popup"><div class="container-fluid"><div class="row mt-2"><div class="col-12"><div class="card">
    <div class="card-header"><h6 class="page-title text-small">{{ $edit ? 'Edit' : 'Pengisian' }} Data Rekomendasi</h6></div>
    <div class="card-body">
        @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
        <form action="{{url('/data-rekomendasi-save')}}" method="POST" id="form-entry">@csrf
            <input type="hidden" name="id" value="{{ $edit->id ?? '' }}">
            @if($edit)
                <input type="hidden" name="id_lhp" value="{{old('id_lhp',$edit->id_lhp)}}"><input type="hidden" name="id_temuan" value="{{old('id_temuan',$edit->id_temuan)}}">
                <div class="row">
                    <div class="col-md-6 mb-2"><label class="form-label">Nomor LHP</label><input class="form-control" readonly value="{{$edit->nomor_lhp}}"></div>
                    <div class="col-md-6 mb-2"><label class="form-label">Temuan</label><textarea class="form-control" readonly rows="2">{{$edit->temuan}}</textarea></div>
                </div>
            @else
                <div class="row">
                    <div class="col-md-6 mb-2"><label class="form-label">Pilih LHP *</label><select class="form-select" name="id_lhp" id="id_lhp" required><option value="">Pilih LHP</option>@foreach($lhp as $item)<option value="{{$item->id}}" @if(old('id_lhp')==$item->id) selected @endif>{{$item->nomor_lhp}} ({{$item->tahun}})</option>@endforeach</select></div>
                    <div class="col-md-6 mb-2"><label class="form-label">Pilih Temuan *</label><select class="form-select" name="id_temuan" id="id_temuan" required><option value="">Pilih temuan</option>@foreach($temuan as $item)<option data-lhp="{{$item->id_lhp}}" value="{{$item->id}}" @if(old('id_temuan')==$item->id) selected @endif>{{$item->nomor_lhp}} — {{\Illuminate\Support\Str::limit(strip_tags($item->temuan),120)}}</option>@endforeach</select></div>
                </div>
            @endif
            <div class="row">
                <div class="col-md-6 mb-2"><label class="form-label">Nomor Referensi LHP</label><input class="form-control" name="no_reff_lhp" maxlength="100" value="{{old('no_reff_lhp',$edit->no_reff_lhp ?? '')}}"></div>
                <div class="col-md-6 mb-2"><label class="form-label">Nomor Referensi IDT *</label><input class="form-control" name="no_reff_idt" maxlength="100" required value="{{old('no_reff_idt',$edit->no_reff_idt ?? '')}}"></div>
                <div class="col-12 mb-2"><label class="form-label">Uraian Rekomendasi *</label><textarea class="form-control" name="rekomendasi" id="rekomendasi" rows="4" required>{{old('rekomendasi',$edit->rekomendasi ?? '')}}</textarea></div>
                <div class="col-12 mb-2"><div class="alert alert-info mb-0">Nilai kerugian negara dan nilai SS merupakan ringkasan otomatis dari alokasi pada menu Plot Rekomendasi Satker.</div></div>
                <div class="col-12 mb-2"><label class="form-label">Tagging Temuan</label><input class="form-control" name="tagging_temuan" maxlength="300" value="{{old('tagging_temuan',$edit->tagging_temuan ?? '')}}"></div>
            </div>
            <div class="mt-3"><button class="btn btn-primary btn-sm" type="submit"><i class="fa fa-save"></i> Save</button> <button class="btn btn-secondary btn-sm" type="button" onclick="window.parent.$('#modal-iframe').iziModal('close');"><i class="fa fa-times-circle"></i> Cancel</button></div>
        </form>
    </div>
</div></div></div></div>
<script src="{{asset('assets')}}/js/jquery.validate.min.js"></script><script src="{{asset('assets')}}/plugins/tinymce/tinymce.min.js"></script>
<script>
$(function(){
    $('#form-entry').validate({errorClass:'help-inline',errorElement:'span'});
    tinymce.init({forced_root_block:'',selector:'#rekomendasi',height:180,menubar:false,plugins:['lists link charmap code fullscreen paste wordcount'],toolbar:'bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent'});
    function filterTemuan(){var lhp=$('#id_lhp').val();$('#id_temuan option').each(function(){var o=$(this);if(!o.val())return;o.prop('hidden',!!lhp && o.data('lhp')!=lhp);});if($('#id_temuan option:selected').prop('hidden'))$('#id_temuan').val('');}
    $('#id_lhp').on('change',filterTemuan);filterTemuan();
});
</script>
@endsection
