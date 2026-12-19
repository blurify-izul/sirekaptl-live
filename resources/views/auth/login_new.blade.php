<!DOCTYPE html>
<html lang="en">

<head>
    <!-- <meta charset="utf-8" />
    <title> | Hyper - Responsive Bootstrap 5 Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
    <meta content="Coderthemes" name="author" />
    App favicon
    <link rel="shortcut icon" href="assets/images/favicon.ico"> -->

    <meta charset="utf-8" />    
    <title>SIREKAPTL - Sistem Informasi Rekapsssitulasi Tindak Lanjut Laporan Hasil Pemeriksaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta content="SIREKAPTL - Sistem Informasi Rekapitulasi Tindak Lanjut Laporan Hasil Pemeriksaan" name="description" />
    <meta content="" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('assets') }}/images/favicon.png">       

     <!-- App css -->
     <link href="{{ asset('assets') }}/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
     <link href="{{ asset('assets') }}/css/icons.min.css" rel="stylesheet" type="text/css" />
     <link href="{{ asset('assets') }}/css/app.min.css" rel="stylesheet" type="text/css" />
     <link href="{{ asset('assets') }}/css/custom.css" rel="stylesheet" type="text/css" />
     <link rel="stylesheet" href="{{ asset('assets') }}/css/iziModal.css" />
     <style>

        #notification-popup {
            top: 20px;
            left: 20px;
            right: unset !important;
        }
     </style>

</head>

<body id="body" class="auth-page card-bg">

    <div id="modal-iframe">
        <!-- data-iziModal-fullscreen="true"  data-iziModal-title="Welcome"  data-iziModal-subtitle="Subtitle"  data-iziModal-icon="icon-home" -->
        <!-- Modal content -->
    </div>
    
   <!-- Log In page -->
    <div class="container-fluid">

        <div class="row vh-100">
            <div class="col-12">
                <div class="card-body p-0">
                    <div class="row d-flex align-items-center">
                        
                        <div class="col-md-12 col-xl-12 col-lg-12 p-0 vh-100 d-flex justify-content-center auth-bg">
                            <div class="d-flex align-items-center"> 
                                
                                <div class="row shadow-bg">
                                    <h5 class="title text-center" style="color: white;"><i class="mdi mdi-login"></i> Please Login</h5>
                                        @if(!empty(session('loginTry')) && (int)session('loginTry') >=3)
                                        <h4>Anda telah mencoba 3x login dan gagal, tunggu lah 5 menit</h4>
                                        @else
                                        <form class="my-4"  method="POST" action="{{url('/authenticate')}}">  
                                            @csrf
                                            <input type="hidden" value="web" name="source_from" id="source_from"/>    
                                            <input type="hidden" value="{{session('loginTry')}}" name="try_times" id="try_times"/>  
                                            <div class="input-group mb-3">
                                                <input  required type="text" class="form-control inpt-lgn" id="email" name="email" @error('email') is-invalid @enderror name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="Insert your Email Address"> 
                                                @error('email')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                @enderror 
                                            </div>
                                            <div class="input-group mb-3">
                                                <input type="password" class="form-control inpt-lgn" name="password" id="password" placeholder="Insert your Password" required>  
                                                <span class="input-group-text icon-input" id="basic-addon1" style="cursor: pointer"  onmousedown="showPass('password')" onmouseup="showPass('password')"><i class="mdi mdi-eye-off-outline"></i> </span>
                                                                        
                                                @error('password')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>         
                                            
                
                                            <div class="form-group mb-0 row">
                                                <div class="col-12">
                                                    <div class="d-grid mt-0">
                                                        <button class="btn btn-primary lgn-btn" style="background-color: #f4ac1a !important" type="submit">Login <i class="fas fa-sign-in-alt ms-1"></i></button>
                                                       
                                                    </div>
                                                </div><!--end col--> 
                                            </div> <!--end form-group-->                           
                                        </form><!--end form-->
                                        @endif 
                                        <p class="text-muted mb-0 font-14 text-center">
                                            <span class="text-small font-11 text-black-50">Powered By:</span> <br/>
                                            <img src="{{ asset('assets') }}/images/logo-alomet-kecil.png" style="height: 40px;">
                                            <br/><br/>Tiket Suport: 
                                            <a href="mailto:admin@simonti.com">Hubungi Kami</a>
                                        </p>  
                                        
                                    
                                </div>


                            </div><!--end col-->
                        </div><!--end row-->
                    </div>
                </div><!--end card-body-->
            </div><!--end col-->
        </div><!--end row-->
    </div><!--end container-->
    
    <div id="notification-popup" class="toast position-fixed" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header">
            <h6 class="me-auto my-0"><img src="{{ asset('assets') }}/images/logo-sm2.png" alt="" height="13" ></h6>
            <small id="notification-type" class="">Notification</small>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body" id="notify-body"></div>
    </div>

    <!-- App js -->
    <script src="{{ asset('assets') }}/js/app.js"></script>
    <script src="https://releases.jquery.com/git/jquery-3.x-git.min.js"></script>
   
    <script>
        $(document).ready(function(){
            $("#email").focus();
            @if(Session::has('loginTry')) 
                showNotif("warning", "Login credential tidak sesuai, jika 3x gagal anda harus menunggu 5 menit!");
            @endif 

            @if((int)session('loginTry') >= 3)
                setTimeout(() => {
                    window.location="{{url('/')}}";
                },  60000);
            @endif
        });
    </script>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="{{ asset('assets') }}/js/iziModal.min.js"></script>
<script type="text/javascript">
    $('#reload').click(function () {
        //alert("ss");
        $.ajax({
            type: 'GET',
            url: 'reload-captcha',
            success: function (data) {
                $(".captcha span").html(data.captcha);
            }
        });
    });

    $(".btn-faq").click(function(){
        popUpPage("{{url('/')}}/faq", "650px", "550px");
    });

    function popUpPage(url, width, height){
        
        var widthSize = width;
        var heightSize = height;

        if(width == null)
        {
            widthSize = window.screen.width - 80;
        }
        if(height == null)
        {
            heightSize = window.screen.height - 200;
        }

        $('#modal-iframe').iziModal('destroy');
        $("#modal-iframe").iziModal({
            iframe: true,
            iframeHeight: heightSize,
            width:widthSize,
            iframeURL: url,
            fullscreen: false,
            closeButton: true,
            radius: 0,
            headerColor: '#00A8DB',
            background 	:'#fff',
            padding: '0px',
            focusInput: true,
            arrowKeys : true,
            navigateCaption: true,
            transitionIn: 'fadeInDown',
            transitionOut: 'fadeOutDown',
            title: "<img src='{{ asset('assets') }}/images/small-logo.png' style='height:20px'>",
        });
        $('#modal-iframe').iziModal('open');
    }

    
    function showPass(elm) {
        var x = document.getElementById(elm);
        if (x.type === "password") {
            x.type = "text";
        } else {
            x.type = "password";
        }
    }
</script>


</body>

</html>