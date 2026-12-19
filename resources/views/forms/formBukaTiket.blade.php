@extends('template.headerblank')       
@section('content')    <!-- Page Content-->
<div class="page-content-tab page-content-popup">

    <div class="container-fluid">
       

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h6 class="page-title text-small">Permohonan Pengajuan Tiket</h6>
                    </div><!--end card-header-->
                    <div class="card-body">

                        <div class="col-lg-12">                        
                                <form action="{{url('/')}}/" method="POST" enctype="multipart/form-data" id="form-entry">
                                    <input type="hidden" name="id" id="id" value="@if(!empty($edit)){{$edit->id}}@endif">
                                    @csrf
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-lg-12 col-12 mb-2 mb-lg-0">
                                                <div class="form-group">
                                                    <div class="row">

                                                        <div class="col-lg-12 col-12 mb-2 mt-2 mb-lg-0">
                                                            <label class="form-label">Pembahasan Tiket:</label>
                                                            <textarea class="form-control" rows="3" id="description" name="description">@if(!empty($edit)){{$edit->description}}@endif</textarea>
                                                        </div>

                                                    </div>
                                                </div> 
                                                
                                                <div class="button-items"> 
                                                    <button class="btn btn-primary btn-sm" type="button"><i class="fa fa-save"></i>&nbsp;Save</button>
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
    
	tinymce.init({
        forced_root_block : "",
        selector: '#description',
        height: 400,
        content_style: 'body { Roboto,sans-serif; font-size:14px }',
        menubar: false,
        plugins: [
            'lists link charmap print preview' ,
            'code fullscreen',
            'media paste code wordcount'
        ],
        toolbar: 'undo redo | styles | bold italic | alignleft aligncenter alignright alignjustify | outdent indent | bullist numlist | link image',

    }); 
});

</script>

<!-- end page content -->

@endsection