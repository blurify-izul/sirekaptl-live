<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>{{ config('app.name') }}</title>
    <meta content="{{ config('app.name') }}" name="description" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta id="appMeta" data-login-url="{{ route('login') }}" data-logo-path="{{ config('logo.logo-sm') }}">
    <meta content="" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <link href="{{ asset('assets') }}/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    
    <link rel="stylesheet" href="{{ asset('assets') }}/css/iziModal.css" />
    <link href="{{ asset('assets') }}/css/icons.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets') }}/css/login.css" rel="stylesheet" type="text/css" />       
    <link href="{{ asset('assets') }}/css/themes.css" rel="stylesheet" type="text/css" />
    <link rel="shortcut icon" href="{{ config('logo.logo-sm') }}">  
    <script src="{{ asset('assets') }}/js/jquery-3.5.1.js"></script>
    <script src="{{ asset('assets') }}/js/jquery-ui.js"></script>         
    <script src="{{ asset('assets') }}/js/iziModal.min.js"></script>
    
    <style>
        .auth-bg.bg-login {
            background-image: url("{{ asset('assets/images/bg-login.jpg') }}");
            background-position: right center;
            background-repeat: no-repeat;
            background-size: cover;
        }
        .login-captcha-box {
            width: 304px;
            max-width: 100%;
            padding: 5px 7px;
            border: 1px solid #d3d3d3;
            border-radius: 3px;
            background: #fafafa;
        }
        .login-captcha-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            margin-bottom: 3px;
        }
        .login-captcha-row img {
            max-width: calc(100% - 42px);
            height: auto;
        }
        .login-captcha-box .form-control {
            min-height: 24px;
            height: 24px;
            padding: 2px 6px;
        }
    </style>
</head>
<body id="body" class="auth-page">
@include('layouts.login-skeleton')
<div id="modal-iframe">
    <!-- data-iziModal-fullscreen="true"  data-iziModal-title="Welcome"  data-iziModal-subtitle="Subtitle"  data-iziModal-icon="icon-home" -->
    <!-- Modal content -->
</div>
<!-- Log In page -->
<div class="container-md">
    <div class="row vh-100 d-flex justify-content-center">
        <div class="col-12 align-self-center">

            <div class="card-body">
                <div class="row">
                    <div class="col-lg-4 pad-right-0">
                        <div class="card auth-login h-100">
                            <div class="card-body p-0 auth-header-box">
                                <div class="text-center">
                                    <p class="text-muted pt-5">&nbsp;</p>
                                </div>
                                <a href="{{ route('login') }}" class="logo d-flex justify-content-center pb-3">
                                    <img src="{{ config('logo.logo-login') }}" height="62" alt="logo" class="auth-logo">
                                </a>
                            </div>
                            <div class="card-body p-5 pt-0">
                                <form action="{{url('/authenticate')}}" class="needs-validation" method="post" novalidate>
                                    @if(session('error'))
                                        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
                                    @endif
                                    @csrf                         
                                    <input type="hidden" value="web" name="source_from" id="source_from"/>    
                                    <input type="hidden" value="{{session('loginTry')}}" name="try_times" id="try_times"/>  
                                    <div class="input-group mb-2">
                                        <div class="input-group">
                                            <div class="input-group-text icon-login"><i class="ti ti-mail"></i></div>
                                            <input type="email" class="form-control input-login" id="email" name="email" placeholder="Masukkan alamat email" required>
                                        </div>
                                            @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                        @enderror                                                
                                    </div>

                                    <div class="input-group mb-2">
                                        <div class="input-group">
                                            <div class="input-group-text icon-login"><i class="ti ti-key"></i></div>
                                            <input type="password" class="form-control input-login" id="password" name="password" placeholder="Masukkan kata sandi" required>
                                        </div>
                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="input-group mb-0">
                                        <div class="login-captcha-box">
                                            <div class="login-captcha-row">
                                                <img id="login-captcha-image" src="{{ captcha_src() }}" width="150" height="40" alt="Gambar kode CAPTCHA">
                                                <button class="btn btn-outline-secondary btn-sm" id="login-captcha-refresh" type="button" title="Ganti kode CAPTCHA" aria-label="Ganti kode CAPTCHA"><i class="ti ti-refresh" aria-hidden="true"></i></button>
                                            </div>
                                            <label class="visually-hidden" for="captcha">Kode CAPTCHA</label>
                                            <input class="form-control form-control-sm @error('captcha') is-invalid @enderror" type="text" id="captcha" name="captcha" maxlength="6" pattern="[A-Za-z0-9]{6}" autocomplete="off" spellcheck="false" placeholder="Masukkan 6 karakter" required>
                                            @error('captcha')
                                                <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    
                                    <div class="form-group mb-0 row">
                                        <div class="col-12">
                                            <div class="d-grid mt-3">
                                                <button class="btn btn-primary" type="submit"><i class="ti ti-login ms-1"></i> Masuk</button>
                                                
                                            </div>
                                            
                                        </div><!--end col-->
                                    </div> <!--end form-group-->
                                    
                                </form><!--end form-->
                            </div><!--end card-body-->
                        </div><!--end card-->
                    </div><!--end col-->

                    <div class="col-lg-8 pad-left-0">
                        <div class="auth-bg h-100 bg-login">

                        </div>
                    </div>
                    <div class="col-lg-12 mt-2 text-center">
                        Powered By: KEMENPU - Biro Keuangan
                    </div>

                </div><!--end row-->
            </div><!--end card-body-->
        </div><!--end col-->
    </div><!--end row-->
</div><!--end container-->
<script src="{{ asset('assets') }}/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('login-captcha-refresh').addEventListener('click', function () {
        const image = document.getElementById('login-captcha-image');
        const input = document.getElementById('captcha');
        const nextUrl = new URL(image.src);
        nextUrl.searchParams.set('refresh', Date.now());
        image.src = nextUrl.toString();
        input.value = '';
        input.focus();
    });
</script>
<script src="{{ asset('assets') }}/js/bootstrap-validator.js"></script>
<script src="{{ asset('assets') }}/js/app.js"></script>
<script src="{{ asset('assets') }}/js/main.js"></script>
<script src="{{ asset('assets/js/login-skeleton.js') }}"></script>


</body>

</html>