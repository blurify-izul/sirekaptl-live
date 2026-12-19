@extends('layouts.headerblank')       
@section('content')    <!-- Page Content-->

<div class="page-content-tab page-content-popup">

    <div class="container-fluid">
       

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="col-lg-12">                        
                            <form action="{{ route('password.email') }}" method="POST" enctype="multipart/form-data" id="form-entry">
                                @csrf
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-lg-12 col-12 mb-2 mb-lg-0">
                                            <div class="form-group">
                                                <div class="row">
                                                    <div class="col-md-12 mt-1">
                                                        <div class="card">
                                                            <div class="card-header">

                                                                <div class="alert custom-alert custom-alert-primary icon-custom-alert shadow-sm fade show" role="alert">                                            
                                                                    <i class="ti ti-key alert-icon text-themes align-self-center font-30 me-3"></i>
                                                                    <div class="alert-text my-1">
                                                                        <h5 class="mb-1 fw-bold mt-0">Lupa Password</h5>
                                                                        <span>Isikan alamat Email untuk reset password</span>
                                                                    </div> 
                                                                </div>

                                                            <div class="card-body">
                                                                
                                                                <div class="col-md-12 mb2">
                                                                    <div class="row">                                                                
                                                                        <div class="col-md-6 mb-2">
                                                                            <label class="form-label">Alamat Email Valid</label>
                                                                            <div class="input-group input-group-sm">
                                                                                <div class="input-group-text"><i class="ti ti-mail"></i></div>
                                                                                <input type="email" name="email" class="form-control form-control-sm" required>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="button-items"> 
                                                                    <button class="btn btn-primary btn-sm" type="submit"><i class="ti ti-send"></i>&nbsp;Kirim</button>
                                                                    <button class="btn btn-secondary btn-sm" onclick="window.parent.$('#modal-iframe').iziModal('close');" type="button"><i class="fa fa-times-circle"></i>&nbsp;Batal</button>
                                                                </div>
                                                            </div>
                                                        </div>                                                        
                                                    </div>
                                                </div>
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

        rules: {
            email: {
                required: true,
                email: true,
                remote: {
                    url: "{{ route('register.check-allow') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        email: function() {
                            return $("input[name='email']").val();
                        }
                    }
                }
            }
        },

        messages: {
            email: {
                required: "<i class='fas fa-exclamation-triangle'></i> Alamat email wajib diisi",
                email: "<i class='fas fa-exclamation-triangle'></i> Format alamat email tidak valid",
                remote: "<i class='fas fa-exclamation-triangle'></i> Alamat email tidak terdaftar"
       
            }
        },

        highlight: function(element, errorClass, validClass) {
            $(element).parents('.control-group').addClass('error');
            $(element).parents('.control-group').removeClass('success');
        },

        unhighlight: function(element, errorClass, validClass) {
            $(element).parents('.control-group').removeClass('error');
            $(element).parents('.control-group').addClass('success');
        }

    });
});
</script>

<!-- end page content -->

@endsection