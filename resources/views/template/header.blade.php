@include('template.menu')  
<!DOCTYPE html>
<html lang="en">
    <head>

        <meta charset="utf-8" />
        <title>{{ config('app.name') }}</title>
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta content="MONEV - Monitoring &amp; Evaluation App" name="description" />
        <meta content="" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta content="" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta http-equiv="Content-Security-Policy" content="script-src 'self' 'unsafe-inline';">

        <!-- App favicon -->
        <link rel="shortcut icon" href="{{ asset('assets') }}/images/favicon.png">    

        <!-- App css -->
        <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/plugins/datatables/media/css/jquery.dataTables.css">
        <link href="{{ asset('assets') }}/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets') }}/css/icons.min.css" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets') }}/css/app.min.css" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets') }}/css/custom.css" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" href="{{ asset('assets') }}/css/iziModal.css" />
        <script src="{{ asset('assets') }}/js/jquery-3.5.1.js"></script>
        <script src="{{ asset('assets') }}/js/jquery-ui.js"></script>         
        <script src="{{ asset('assets') }}/plugins/bootbox/bootbox.js"></script>
        <script src="{{ asset('assets') }}/plugins/bootbox/bootbox.locales.min.js"></script>
        <script src="{{ asset('assets') }}/js/iziModal.js"></script>
        <script src="{{ asset('assets') }}/js/jquery.idle.js"></script>
        <script src="{{ asset('assets') }}/js/moment.js"></script>
        <script>
        var assets = "{{ asset('assets') }}";
        var site_url = "{{url('/')}}";
        
        </script>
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
                    
                    <li class="dropdown">
                        <a class="nav-link dropdown-toggle nav-user" data-bs-toggle="dropdown" href="#" role="button"
                            aria-haspopup="false" aria-expanded="false">
                            <div class="d-flex align-items-center">
                                @php
                                //dd(session('employee'));
                                @endphp
                                @if(!empty(session('employee')))
                                    <img src="{{session('employee')->photo}}" alt="profile-user" class="rounded-circle me-2 thumb-sm" />
                                @else
                                    <img src="{{ asset('assets') }}/images/users/user-vector.png" alt="profile-user" class="rounded-circle me-2 thumb-sm" />
                                @endif
                                <div>
                                    <small class="d-none d-md-block font-11">{{session('user')->email}}</small>
                                    <span class="d-none d-md-block fw-semibold font-12">{{session('user')->name}}<i
                                            class="mdi mdi-chevron-down"></i></span>
                                </div>
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="#" onclick="bukaTiket();"><i class="ti ti-message-dots font-16 me-1 align-text-bottom"></i> Tiket Support</a>
                            <a class="dropdown-item" href="{{url('/')}}/utilitas-user-ganpass"><i class="ti ti-key font-16 me-1 align-text-bottom"></i> Ganti Password</a>
                            <a class="dropdown-item" href="#" onclick="logout();"><i class="ti ti-power font-16 me-1 align-text-bottom"></i> Logout</a>
                        </div>
                    </li>
                </ul><!--end topbar-nav-->

                <ul class="list-unstyled topbar-nav mb-0">                        
                    <li style="margin-right: -13px !important">
                        <button class="nav-link button-menu-mobile nav-icon" id="togglemenu">
                            <i class="ti ti-menu-2"></i>
                        </button>
                    </li>
                    <li>
                        <button class="nav-link button-menu-mobile nav-icon" id="toggleFullScreen">
                            <i class="ti ti-screen-share"></i>
                        </button>
                    </li> 
                    <li>
                        <span class="font-16 text-uppercase">Sistem Informasi Rekapitulasi TLRHP BPK</span>
                    </li>
                    
                </ul>
                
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
                    </script>, <strong>SIREKAPTL</strong> powered by: Kementerian Pekerjaan Umum - Biro Keuangan
                </footer>
            </div>            
        </div>
        
        <div id="notification-popup" class="toast position-fixed" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <h6 class="me-auto my-0">SIREKAP-TL</h6>
                <small id="notification-type" class="">Notifikasi</small>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body" id="notify-body"></div>
        </div>
        
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">{{ csrf_field() }}</form>
        <!-- end page-wrapper -->

        <!-- Javascript  -->   

        <!-- App js -->
        
        <script src="{{ asset('assets') }}/js/app.js"></script>
        <script>
        if ($.fn.dataTable) {
            $.extend(true, $.fn.dataTable.defaults, {
                language: {
                    lengthMenu: "Tampilkan _MENU_ entri",
                    search: "Cari:",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                    infoEmpty: "Tidak ada entri",
                    infoFiltered: "(disaring dari _MAX_ entri)",
                    emptyTable: "Belum ada data",
                    zeroRecords: "Data tidak ditemukan",
                    processing: "Memproses...",
                    loadingRecords: "Memuat...",
                    paginate: { first: "Pertama", last: "Terakhir", next: "Berikutnya", previous: "Sebelumnya" }
                }
            });
        }
        @if(Session::has('notif')) 
            showNotif("{{ Session::get('notif')['type'] }}", "{{ Session::get('notif')['notification'] }}");
        @endif 

        
        $(document).idle({
            onIdle: function()
            {        
                var sessionExist = checkSession();
                if(sessionExist === false) {
                    if(window.parent.$('#modal-iframe').length > 0) {
                        window.parent.$('#modal-iframe').iziModal('close');
                    }

                    setTimeout(function(){
                        bootbox.alert("Session expired, please relogin!", function(){ 
                            window.location = site_url;
                        });
                    }, 800);            
                }      
            },
            idle: 30000
        });

        $('form').on('reset', function() {
            $("input[type='hidden']", $(this)).val('');
        });

        
        $(document).ready(function() {
            $("#toggleFullScreen").click(function(){
                activeFullScreen();
            });
        });

        function bukaTiket()
        {
            popUp(site_url+"/buka-tiket");
        }
        </script>
    @include('template.auditAction')
    </body>
    <!--end body-->
</html>

