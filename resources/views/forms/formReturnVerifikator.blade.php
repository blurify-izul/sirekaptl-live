@extends('template.headerblank')       
@section('content')    <!-- Page Content-->
<div class="page-content-tab page-content-popup">

    <div class="container-fluid">
       

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">

                        <div class="col-lg-12">                        
                            <form action="{{url('/')}}/verifikator-return-save" method="POST" enctype="multipart/form-data" id="form-entry">
                                <input type="hidden" name="id" id="id" value="@if(!empty($edit)){{$edit->id}}@endif">
                                @csrf
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-lg-12 col-12 mb-2 mb-lg-0">
                                            <div class="form-group">
                                                <div class="row">                                                    
                                                    <div class="col-lg-12 col-12 mb-2 mt-2 mb-lg-0">
                                                        <label for="projectName" class="form-label">Alasan Dikembalikan:</label>
                                                        <textarea class="form-control" rows="3" id="alasan_return" name="alasan_return" required></textarea>
                                                    </div>
                                                    
                                                </div>
                                            </div> 
                                            
                                            <div class="button-items"> 
                                                <button class="btn btn-primary btn-sm" type="submit"><i class="fa fa-save"></i>&nbsp;Simpan</button>
                                                <button class="btn btn-secondary btn-sm" onclick="window.parent.$('#modal-iframe').iziModal('close');" type="button"><i class="fa fa-times-circle"></i>&nbsp;Batal</button>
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
        selector: '#alasan_return',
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


</script>

<!-- end page content -->

@endsection