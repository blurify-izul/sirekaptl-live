@extends('template.headerblank')       
@section('content')    <!-- Page Content-->
<div class="page-content-tab page-content-popup">

    <div class="container-fluid">
       
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title"> <i class="ti ti-mail-forward font-14 text-blue"></i>  Permohonan Verifikasi ITJEN</h5>
                    </div>

                    <div class="card-body">
                        <div class="col-lg-12">                        
                            <form action="{{url('/')}}/permohonan-itjen-save" method="POST" enctype="multipart/form-data" id="form-entry">
                                                        
                                <input type="hidden" name="id" id="id" value="@if(!empty($edit)){{$edit->id}}@endif">
                                @csrf

                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-lg-12 col-12 mb-2 mb-lg-0">
                                            <div class="row">
                                                <div class="col-lg-6 col-6 mb-2 mb-lg-2">
                                                    <label for="projectName" class="form-label">Tanggal Permohonan: *</label>
                                                    <input type="date" class="form-control" name="tanggal_permohonan_itjen" id="tanggal_permohonan_itjen" required>
                                                </div>
                                                
                                                <div class="col-lg-6 col-6 mb-2 mb-lg-2">
                                                    <label for="projectName" class="form-label">Nomor Surat: *</label>
                                                    <input type="text" class="form-control" name="no_surat_permohonan_itjen" id="no_surat_permohonan_itjen" required>
                                                </div>

                                                <div class="col-lg-12 col-12 mb-2 mb-lg-2">
                                                    <label for="projectName" class="form-label">Uraian Permohonan:</label>
                                                    <textarea class="form-control" rows="3" id="uraian_permohonan_itjen" name="uraian_permohonan_itjen" placeholder="Uraian Permohonan"></textarea>
                                                </div>

                                                <div class="col-lg-6 col-6 mb-2 mb-lg-2">
                                                    <label for="projectName" class="form-label">Upload Surat Permohonan:</label><br/>
                                                    <label style="cursor: pointer" for="file_permohonan" id="label_file_tl"><i class="ti ti-upload"></i>
                                                        <span class="font-12" id="span_file1">
                                                            @if(!empty($edit->file_permohonan)) 
                                                            <span style="color: green">{{$edit->file_permohonan}}</span>
                                                            @else
                                                            Anda Belum Upload File
                                                            @endif
                                                        </span>
                                                    </label>
                                                    <input type="file" data-number="1" class="form-control file-upload" name="file_permohonan" id="file_permohonan" style="display:none;">
                                                </div>
                                            </div>                                                                    
                                        </div>
                                    </div>
                                </div>
                            
                                <div class="button-items"> 
                                    <button class="btn btn-primary btn-sm" type="button" onclick="submitForm()"><i class="fa fa-save"></i>&nbsp;Simpan Permohonan</button>
                                    <button class="btn btn-secondary btn-sm" onclick="window.parent.$('#modal-iframe').iziModal('close');" type="button"><i class="fa fa-times-circle"></i>&nbsp;Batal</button>
                                </div>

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


function submitForm()
{
    ConfirmCallback("Apakah anda sudah yakin dengan isian anda karena proses ini tidak bisa dibatalkan?", 
        function(){
            $('#form-entry').submit();
        }, 
        function(){
            return false;
        }
    );
}

$(document).ready(function() {
	var errorClass;
    var errorElement;
	$("#form-entry").validate({
        errorClass: "help-inline",
        errorElement: "span",
        highlight:function(element, errorClass, validClass) {
            showNotif("warning", "Terdapat isian yang belum lengkap yang bertanda bintang");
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
        selector: '#uraian_permohonan_itjen',
        height: 300,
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

    $('.file-upload').change(function(e) {
        if (e.target.files[0])
        {
            let number = $(this).data("number");
            let spanName = "span_file"+number;
            $("#"+spanName).html("<span style='color:green'>"+e.target.files[0].name+"</span>");
        }
    });

});


</script>

<!-- end page content -->

@endsection