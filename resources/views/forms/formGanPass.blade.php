@extends('template.header')       
@section('content')    <!-- Page Content-->
<link href="{{ asset('assets') }}/css/jquery.passwordRequirements.css" rel="stylesheet" type="text/css" />
<!-- Page-Title -->
<div class="row">
    <div class="col-sm-12">
        <div class="page-title-box">
            <div class="float-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">MONEV</a>
                    </li><!--end nav-item-->
                    <li class="breadcrumb-item"><a href="#">Utilitas</a>
                    </li><!--end nav-item-->
                    <li class="breadcrumb-item active">User Management</li>
                </ol>
            </div>
        </div><!--end page-title-box-->
    </div><!--end col-->
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <div class="col-lg-12">
                    <div class="row">                               
                        <form action="{{url('/')}}/utilitas-user-savepassword" method="POST" enctype="multipart/form-data" id="form-entry">
                            <input type="hidden" name="id" id="id" value="@if(!empty($edit)){{session('user')->email}}@endif">
                            @csrf
                            <div class="col-lg-4">
                                <div class="card-body border">
                                    
                                    <div class="mb-3 row">
                                        <label for="example-text-input" class="col-sm-4 col-form-label">Password Baru *</label>
                                        <div class="col-sm-8">
                                            <input class="form-control" type="password" id="pass1" name="pass1">
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3 row">
                                      <label for="example-text-input" class="col-sm-4 col-form-label">Re-type *</label>
                                      <div class="col-sm-8">
                                          <input class="form-control" type="password" id="pass2" name="pass2">
                                      </div>
                                  </div>
                                </div>

                                <div class="button-items text-center"> 
                                    <button class="btn btn-primary btn-sm" id="tombolSave" type="submit"><i class="fa fa-save"></i>&nbsp;Simpan</button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>

            </div><!--end card-body-->
        </div><!--end card-->
    </div> <!-- end col -->
</div> <!-- end row -->

<script src="{{ asset('assets') }}/js/jquery.validate.min.js"></script>
<script src="{{ asset('assets') }}/js/PassRequirements.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    $("#form-entry").validate({        
        rules:{
            pass1: {
                required: true
            },
            pass2: {
                required: true,
                equalTo: "#pass1"
            } 
        },        
        messages: {
            pass1: {
                required: "Tidak Bolehh kosong!",
            },
            pass2: {
                required: "Tidak Boleh kosong!",
                equalTo: "Re-type password tidak sama!"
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

    $("#pass1").PassRequirements({
        rules: {
            containSpecialChars: {
                text: "Your input should contain at least minLength special character(s)",
                minLength: 1,
                regex: new RegExp('([^!,%,&,@,#,$,^,*,?,_,~])', 'g')
            },
            containNumbers: {
                text: "Your input should contain at least minLength number(s)",
                minLength: 2,
                regex: new RegExp('[^0-9]', 'g')
            }
        }
    });
});



</script>

<!-- end page content -->

@endsection