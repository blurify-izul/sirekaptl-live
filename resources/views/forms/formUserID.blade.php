@extends('template.headerblank')       
@section('content')    <!-- Page Content-->

<link href="{{ asset('assets') }}/css/jquery.passwordRequirements.css" rel="stylesheet" type="text/css" />
<div class="page-content-tab page-content-popup">

    <div class="container-fluid">
       

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h6 class="page-title text-small">Form User ID</h6>
                    </div><!--end card-header-->
                    <div class="card-body">

                        <div class="col-lg-12">
                            <div class="row">                               
                                <form action="{{url('/')}}/utilitas-user-save" method="POST" enctype="multipart/form-data" id="form-entry">
                                    <input type="hidden" name="id" id="id" value="@if(!empty($edit)){{$edit->email}}@endif">
                                    @csrf
                                    <div class="col-lg-8">
                                        <div class="card-body border">
                                            <div id="carbon-block"></div>
                                            <div class="jquery-script-clear"></div>
                                            
                                            <div class="mb-3 row">
                                                <label for="example-text-input" class="col-sm-3 col-form-label text-end">Email *</label>
                                                <div class="col-sm-9">
                                                    <input class="form-control" type="email" value="@if(!empty($edit)){{$edit->email}}@endif" id="email" name="email" @if(!empty($edit)) disabled @endif>
                                                    @if(!empty($edit))
                                                        <input type="hidden" name="email" id="email" value="{{$edit->email}}">
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="mb-3 row">
                                                <label for="example-text-input" class="col-sm-3 col-form-label text-end">Nama Lengkap *</label>
                                                <div class="col-sm-9">
                                                    <input class="form-control" type="text" value="@if(!empty($edit)){{$edit->name}}@endif" id="name" name="name">
                                                </div>
                                            </div>

                                            <div class="mb-3 row">
                                              <label for="example-text-input" class="col-sm-3 col-form-label text-end">User Type</label>
                                              <div class="col-sm-9">
                                                  <select class="form-select" id="user_level" name="user_level">
                                                     <option value="1" @if(!empty($edit) && $edit->user_level == 1) selected @endif>Super User</option>
                                                  </select>
                                              </div>
                                            </div>

                                            <div class="mb-3 row">
                                                <label for="example-text-input" class="col-sm-3 col-form-label text-end">Password *</label>
                                                <div class="col-sm-9">
                                                    <input class="pass_test form-control" type="password"  id="pass1" name="pass1">
                                                </div>
                                            </div>
                                            
                                            <div class="mb-3 row">
                                              <label for="example-text-input" class="col-sm-3 col-form-label text-end">Re-type Password *</label>
                                              <div class="col-sm-9">
                                                  <input class="form-control" type="password" id="pass2" name="pass2">
                                              </div>
                                          </div>
                                        </div>

                                        <div class="button-items text-center"> 
                                            <button class="btn btn-primary btn-sm" id="tombolSave" type="submit" disabled><i class="fa fa-save"></i>&nbsp;Simpan</button>
                                            <button class="btn btn-secondary btn-sm" onclick="window.parent.$('#modal-iframe').iziModal('close');" type="button"><i class="fa fa-times-circle"></i>&nbsp;Batal</button>
                                        </div>
                                    </div>
                                </form>

                            </div>
                        </div>                        
                    </div><!--end card -body-->
                </div>
            </div> 

        </div> <!-- end row -->
    
    </div><!-- container -->

   
</div>
<script src="{{ asset('assets') }}/js/jquery.validate.min.js"></script>
<script src="{{ asset('assets') }}/js/PassRequirements.js"></script>
<script type="text/javascript">

function setDirektorat(elmVal)
{
    console.log(elmVal);
    if(parseFloat(elmVal) === 3)
    {
        $("#div_id_direktorat").show();
    }
    else
    {
        $("#div_id_direktorat").hide();
    }
}

$(document).ready(function() {
	
    $("#form-entry").validate({        
        rules:{
            email: {
                required: true,
                email: true,
                remote: {
                    url: "{{url('/')}}/utilitas-user/checkexist",
                    type: "POST",
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    data: {
                        email: function(){ return $("#email").val(); }
                    }
                }  
            },
            name: {
                required: true
            },
            pass1: {
                required: true
            },
            pass2: {
                required: true,
                equalTo: "#pass1"
            } 
        },        
        messages: {
            email: {
                required: "Tidak Bolehh kosong!",
                email: "Format email address untuk user Login",
                remote: "Email sudah digunakan!"
            },
            name: {
                required: "Tidak Boleh kosong!",
            },
            pass1: {
                required: "Tidak Boleh kosong!",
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

    setDirektorat($("#user_level").val());
    
});
</script>

<!-- end page content -->

@endsection