@include('layouts.menu') 
<!DOCTYPE html>
<html lang="en">
    <head>
         
        
        <meta charset="utf-8" />
        <title>{{ $pageTitle ?? config('app.name') }}</title>
        <meta content="{{ $pageTitle ?? config('app.name') }}" name="description" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta content="" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta content="" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta id="appMeta" 
        data-logo-path="{{ config('logo.logo-sm') }}" 
        data-auth-check-url="{{ route('auth.check') }}" 
        data-login-url="{{ route('login') }}"
        data-check-inbox-url="{{ route('inbox-task.count') }}"
        data-user-type="{{auth()->user()->user_type}}"
        >
        
        <!-- App favicon -->
        <link rel="shortcut icon" href="{{ config('logo.logo-sm') }}">    

        <!-- App css -->
        <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/plugins/datatables/media/css/jquery.dataTables.css">
        <link href="{{ asset('assets') }}/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets') }}/css/icons.min.css" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets') }}/css/app.css" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets') }}/css/custom.css" rel="stylesheet" type="text/css" />        
        <link href="{{ asset('assets') }}/css/themes.css" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" href="{{ asset('assets') }}/css/iziModal.css" />
        
        @include('layouts.app')  

        <script src="{{ asset('assets') }}/js/jquery-3.5.1.js"></script>
        <script src="{{ asset('assets') }}/js/jquery-ui.js"></script>         
        <script src="{{ asset('assets') }}/plugins/bootbox/bootbox.js"></script>
        <script src="{{ asset('assets') }}/plugins/bootbox/bootbox.locales.min.js"></script>
        <script src="{{ asset('assets') }}/js/iziModal.min.js"></script>
        <script src="{{ asset('assets') }}/js/jquery.idle.js"></script>
        <script src="{{ asset('assets') }}/js/moment.js"></script>        
        <script src="{{ asset('assets') }}/js/session-handler.js"></script>   
        
    </head>

    <body id="body" class="">        
        <div id="modal-iframe">
            <!-- data-iziModal-fullscreen="true"  data-iziModal-title="Welcome"  data-iziModal-subtitle="Subtitle"  data-iziModal-icon="icon-home" -->
            <!-- Modal content -->
        </div>
        
        @yield('menu')

        <!-- Top Bar Start -->
        <!-- Top Bar Start -->
        {{ csrf_field() }}
        <div class="topbar">            
            <!-- Navbar -->
            <nav class="navbar-custom" id="navbar-custom">    
                <ul class="list-unstyled topbar-nav float-end mb-0">
                    @if(auth()->user()->user_type != "public")
                    <li class="dropdown notification-list">
                        <a class="nav-link dropdown-toggle arrow-none nav-icon" data-bs-toggle="dropdown" href="#" role="button"
                            aria-haspopup="false" aria-expanded="false">
                            <i class="ti ti-bell"></i>
                            <span class="alert-badge" class="top-notification-bell"></span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-lg pt-0">
                    
                            <h6 class="dropdown-item-text font-15 m-0 py-3 border-bottom d-flex justify-content-between align-items-center">
                                Notifications
                            </h6> 
                            <div class="notification-menu">
                                <!-- item-->
                                <a href="{{route('pelayanan.inbox.list')}}" class="dropdown-item py-3">
                                    <small class="float-end text-danger ps-2" id="top-bell-text"></small>
                                    <div class="media">
                                        <div class="avatar-md bg-soft-primary">
                                            <i class="ti ti-inbox"></i>
                                        </div>
                                        <div class="align-self-center ms-2 text-truncate">
                                            <h6 class="my-0 fw-normal text-dark">PTSP Inbox</h6>
                                            <small class="text-muted mb-0">Permohonan PTSP Masuk ke Inbox Anda.</small>
                                        </div><!--end media-body-->
                                    </div><!--end media-->
                                </a><!--end-item-->
                                <!-- item-->
                            </div>
                        </div>
                    </li>
                    @endif

                    <li class="dropdown">
                        <a class="nav-link dropdown-toggle nav-user" data-bs-toggle="dropdown" href="#" role="button"
                            aria-haspopup="false" aria-expanded="false">
                            <div class="d-flex align-items-center">
                                @if (auth()->user()->profileUser?->foto)
                                    <img src="{{ route('profile.foto') }}" alt="profile-user" class="rounded-circle me-2 thumb-sm">
                                @endif
                                
                                <div>
                                    <small class="d-none d-md-block font-11">{{auth()->user()->email}}</small>
                                    <span class="d-none d-md-block fw-semibold font-12">{{auth()->user()->profileUser?->nama_lengkap}}<i
                                            class="mdi mdi-chevron-down"></i></span>
                                </div>
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="{{route('setting.profile')}}"><i class="ti ti-user font-16 me-1 align-text-bottom"></i> Profile</a>
                            <a class="dropdown-item" href="{{route('setting.gantipassword')}}""><i class="ti ti-key font-16 me-1 align-text-bottom"></i> Ganti Password</a>
                            <a class="dropdown-item" href="#" onclick="logout();"><i class="ti ti-power font-16 me-1 align-text-bottom"></i> Logout</a>
                        </div>
                    </li>
                </ul><!--end topbar-nav-->

                
                <div id="topbar-left_body">
                    <a href="{{url('/')}}" class="logo">
                        <img src="{{ config('logo.logo') }}" alt="logo-large" id="img-logo-body" class="logo-lg logo-dark">
                    </a><!--end logo-->
                </div>

            </nav>
            <!-- end navbar-->
        </div>
        <!-- Top Bar End -->
        <!-- Top Bar End -->
        
        

        <div class="page-wrapper">
            <div class="page-content-tab">
                @if(Session::has('notif')) 
                    @if(Session::get('notif')['type'] == "error")
                    <div class="row">
                        <div class="col-lg-12">
                            @if(!empty(Session::get('notif')['exception']))
                            <div class="alert alert-danger border-0" role="alert">                    
                                <strong>Error: </strong> {{Session::get('notif')['exception']}}                    
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif
                @endif
                
                <div class="container-fluid"> 
                    @yield('content')         
                </div>

                <footer class="footer text-center text-sm-start">
                    &copy; <script>
                        document.write(new Date().getFullYear())
                    </script>, Powered By: KEMENAG Kota Cimahi 
                </footer>
            </div>            
        </div>
        <div id="notification-popup" class="toast position-fixed" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <h6 class="me-auto my-0"><img src="{{ config('logo.logo-sm2') }}" alt="" height="13" ></h6>
                <small id="notification-type" class="">Notification</small>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body" id="notify-body"></div>
        </div>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">{{ csrf_field() }}</form>
        <!-- end page-wrapper -->

        <!-- Javascript  -->   

        <!-- App js -->
        
        <script src="{{ asset('assets') }}/js/app.js"></script>
        <script src="{{ asset('assets') }}/js/main.js"></script>
        <script>
            @if(Session::has('notif')) 
                showNotif("{{ Session::get('notif')['type'] }}", "{{ Session::get('notif')['notification'] }}");
            @endif 
            
            $(document).ready(function() {
                $("#toggleFullScreen").click(function(){
                    activeFullScreen();
                });
            });
        </script>    
        
        <script src="{{ asset('assets/js/page-skeleton.js') }}"></script>

    </body>
    <!--end body-->
</html>

