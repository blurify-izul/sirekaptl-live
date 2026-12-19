@extends('template.headerblank')       
@section('content')    <!-- Page Content-->
<div class="page-content-tab page-content-popup">

    <div class="container-fluid">
       

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h6 class="page-title text-small">Pengisian Tagging Temuan</h6>
                    </div><!--end card-header-->
                    <div class="card-body">

                        <div class="col-lg-12">                        
                                <form action="{{url('/')}}/tagging-temuan-save" method="POST" enctype="multipart/form-data" id="form-entry">
                                    <input type="hidden" name="id" id="id" value="@if(!empty($edit)){{$edit->id}}@endif">
                                    @csrf
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-lg-12 col-12 mb-2 mb-lg-0">
                                                <div class="form-group">
                                                    <div class="row">

                                                        <div class="col-lg-3 col-3 mb-2 mt-2 mb-lg-0">
                                                            <label class="form-label">Kode:*</label>
                                                            <input type="text" class="form-control" value="@if(!empty($edit)){{$edit->kode}}@endif" name="kode" id="kode" placeholder="Kode" @if(!empty($edit)) disabled @endif required>
                                                        </div>
                                                        
                                                        <div class="col-lg-9 col-9 mb-2 mt-2 mb-lg-0">
                                                            <label class="form-label">Nama Tagging Temuan:*</label>
                                                            <input type="text" class="form-control" value="@if(!empty($edit)){{$edit->nama}}@endif" name="nama" id="nama" placeholder="Nama Jenis Temuan" required>
                                                        </div>

                                                        <div class="col-lg-12 col-12 mb-2 mt-2 mb-lg-0">
                                                            <label class="form-label">Deskripsi:</label>
                                                            <textarea class="form-control" rows="3" id="description" name="description">@if(!empty($edit)){{$edit->description}}@endif</textarea>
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
        rules:{
            kode: {
                required: true,
                remote: {
                    url: "{{url('/')}}/tagging-temuan-checkexist",
                    type: "POST",
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    data: {
                        kode: function(){ return $("#kode").val(); }
                    }
                }
            }
        },        
        messages: {
            kode: {
                remote: "<i class='fas fa-exclamation-triangle'></i> Kode tersebut telah digunakan!"
            }
        },    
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
        selector: '#description',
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