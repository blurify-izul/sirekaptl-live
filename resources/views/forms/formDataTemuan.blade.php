@extends('template.headerblank')       
@section('content')    <!-- Page Content-->
<div class="page-content-tab page-content-popup">

    <div class="container-fluid">
       

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h6 class="page-title text-small">Pengisian Data Temuan</h6>
                    </div><!--end card-header-->
                    <div class="card-body">

                        <div class="col-lg-12">                        
                                <form action="{{url('/')}}/data-lhp-save" method="POST" enctype="multipart/form-data" id="form-entry">
                                    <input type="hidden" name="id" id="id" value="@if(!empty($edit)){{$edit->id}}@endif">
                                    @csrf
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-lg-12 col-12 mb-2 mb-lg-0">
                                                <div class="form-group">
                                                    <div class="row">

                                                        <div class="col-lg-3 col-3 mb-2 mt-2 mb-lg-0">
                                                            <label for="projectName" class="form-label">Pilih Nomor LHP:*</label>
                                                            <div class="input-group mb-2" title="<i class='fa fa-info-circle'></i> Klik untuk memilih Nomo LHP (untuk tambah data)" data-bs-html="true" data-bs-toggle="tooltip" data-bs-placement="top">
                                                                <span class="input-group-text"  @if(empty($edit)) style="cursor: pointer" onclick="browseLHP()" @endif ><i class="ti ti-search"></i></span>
                                                                <input type="text" readonly class="form-control" value="@if(!empty($edit)){{$edit->nomor_lhp}}@endif" name="nomor_lhp" id="nomor_lhp" @if(empty($edit)) onclick="browseLHP()" @endif placeholder="Klik untuk mencari.." required>
                                                                <input type="hidden" name="id_lhp" id="id_lhp" value="@if(!empty($edit)){{$edit->id_lhp}}@endif">
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-3 col-3 mb-2 mt-2 mb-lg-0">
                                                            <label class="form-label">Tahun LHP IPS:*</label>
                                                            <input type="text" class="form-control" value="@if(!empty($edit)){{$edit->tahun}}@endif" name="tahun" id="tahun" placeholder="Tahun" readonly>
                                                        </div>
                                                        
                                                        <div class="col-lg-3 col-3 mb-2 mt-2 mb-lg-0">
                                                            <label class="form-label">Tagging Temuan:</label>
                                                            <input type="text" class="form-control" value="@if(!empty($edit)){{$edit->tagging_temuan}}@endif" name="tagging_temuan" id="tagging_temuan" placeholder="Tagging Temuan" readonly>
                                                        </div>

                                                        <div class="col-lg-3 col-3 mb-2 mt-2 mb-lg-0">
                                                            <label class="form-label">Jenis Temuan:*</label>
                                                            <select class="form-select" id="jenis_temuan" name="jenis_temuan">
                                                                @foreach($jenis_temuan as $dt)
                                                                    <option value="{{$dt->id}}" @if(!empty($edit) && $edit->id_jenis_temuan === $dt->id) selected @endif>{{$dt->kode}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                        <div class="col-lg-12 col-12 mb-2 mt-2 mb-lg-0">
                                                            <label class="form-label">Uraian Temuan:</label>
                                                            <textarea class="form-control" rows="3" id="temuan" name="temuan">@if(!empty($edit)){{$edit->temuan}}@endif</textarea>
                                                        </div>

                                                    </div>
                                                </div> 
                                                
                                                <div class="button-items"> 
                                                    <button class="btn btn-primary btn-sm" type="submit"><i class="fa fa-save"></i>&nbsp;Save</button>
                                                    <button class="btn btn-secondary btn-sm" onclick="window.parent.$('#modal-iframe').iziModal('close');" type="button"><i class="fa fa-times-circle"></i>&nbsp;Cancel</button>
                                                </div>
                                            </div>                                           
                                            
                                        </div>
                                        
                                    </div><!--end form-group-->

                                </form>
                        </div>                        
                    </div><!--end card -body-->
                </div>
            </div> 

        </div> <!-- end row -->
    
    </div><!-- container -->

   
</div>
<script src="{{ asset('assets') }}/js/jquery.validate.min.js"></script>
<script src="{{ asset('assets') }}/plugins/tinymce/tinymce.min.js"></script>
<script type="text/javascript">

$(document).ready(function() {
    
	var errorClass;
    var errorElement;
    $("#form-entry").validate({    
        errorClass: "help-inline",
        errorElement: "span",
        highlight:function(element, errorClass, validClass) {
            $(element).parents('.control-group').addClass('error');
            $(element).parents('.control-group').removeClass('success');
        },
        unhighlight: function(element, errorClass, validClass) {
            $(element).parents('.control-group').removeClass('error');
            $(element).parents('.control-group').addClass('success');
        }
    });

    tinymce.init({
        forced_root_block : "",
        selector: '#temuan',
        height: 200,
        content_style: 'body { Roboto,sans-serif; font-size:14px }',
        menubar: false,
        plugins: [
            'lists link charmap print preview' ,
            'code fullscreen',
            'media paste code wordcount'
        ],
        toolbar: 'bold italic | alignleft aligncenter ' +
            'alignright alignjustify | bullist numlist outdent indent',
    }); 
});

function browseLHP()
{
    popUp(site_url+"/browse-lhp");
}
</script>

<!-- end page content -->

@endsection