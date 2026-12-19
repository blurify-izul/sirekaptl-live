@section('menu')
<!-- leftbar-tab-menu -->
<div class="leftbar-tab-menu">
    <div class="main-icon-menu">
        <a href="{{url('/dashboard-kegiatan')}}" class="logo logo-metrica d-block text-center">
            <span>
                <img src="{{ asset('assets') }}/images/logo-sm-wihte.png" alt="logo-small" class="logo-sm">
            </span>
        </a>
        <div class="main-icon-menu-body">
            <div class="position-reletive h-100" data-simplebar style="overflow-x: hidden;">
                <ul class="nav nav-tabs" role="tablist" id="tab-menu">

                    <li class="nav-item" data-bs-toggle="tooltip" data-bs-placement="right" title="Dashboard &amp; Reports" data-bs-trigger="hover">
                        <a href="#sub-dashboard" id="dashboard-tab" class="nav-link">
                            <i class="ti ti-dashboard menu-icon"></i>
                        </a><!--end nav-link-->
                    </li><!--end nav-item-->

                    @if((int) session('user')->user_level === 1)
                    <li class="nav-item" data-bs-toggle="tooltip" data-bs-placement="right" title="Data Master" data-bs-trigger="hover">
                        <a href="#sub-datamaster" id="datamaster-tab" class="nav-link">
                            <i class="ti ti-database menu-icon"></i>
                        </a><!--end nav-link-->
                    </li><!--end nav-item-->
                    @endif   

                    <li class="nav-item" data-bs-toggle="tooltip" data-bs-placement="right" title="Laporan Hasil Pemeriksaan" data-bs-trigger="hover">
                        <a href="#sub-monev" id="inventaris-tab" class="nav-link">
                            <i class="ti ti-list-check menu-icon"></i>
                        </a><!--end nav-link-->
                    </li><!--end nav-item-->    

                    <li class="nav-item" data-bs-toggle="tooltip" data-bs-placement="right" title="Data Inquiry" data-bs-trigger="hover">
                        <a href="#sub-inquiry" id="inquiry-tab" class="nav-link">
                            <i class="ti ti-search menu-icon"></i>
                        </a><!--end nav-link-->
                    </li><!--end nav-item-->
                    
                    <li class="nav-item" data-bs-toggle="tooltip" data-bs-placement="right" title="Laporan" data-bs-trigger="hover">
                        <a href="#sub-laporan" id="laporan-tab" class="nav-link">
                            <i class="ti ti-file-analytics menu-icon"></i>
                        </a><!--end nav-link-->
                    </li><!--end nav-item-->
                    
                    @if((int) session('user')->user_level === 1)
                    <li class="nav-item" data-bs-toggle="tooltip" data-bs-placement="right" title="Settings" data-bs-trigger="hover">
                        <a href="#sub-utilitas" id="utilitas-tab" class="nav-link">
                            <i class="ti ti-settings menu-icon"></i>
                        </a><!--end nav-link-->
                    </li><!--end nav-item-->    
                    @endif

                    <li class="nav-item" data-bs-toggle="tooltip" data-bs-placement="right" title="Logout" data-bs-trigger="hover">
                        <a href="javascript:void(0)" class="nav-link" onclick="logout();">
                            <i class="ti ti-logout menu-icon"></i>
                        </a><!--end nav-link-->
                    </li><!--end nav-item-->

                </ul><!--end nav-->
            </div><!--end /div-->
        </div><!--end main-icon-menu-body-->
        <div class="gunungan-menu"></div>
    </div>
    <!--end main-icon-menu-->

    <div class="main-menu-inner">
        <!-- LOGO -->
        <div class="topbar-left">
            <a href="{{url('/')}}" class="logo">
                <span>
                    <img src="{{ asset('assets') }}/images/logo-dark.png" alt="logo-large" class="logo-lg logo-dark">
                    <img src="{{ asset('assets') }}/images/logo.png" alt="logo-large" class="logo-lg logo-light">
                </span>
            </a><!--end logo-->
        </div><!--end topbar-left-->
        <!--end logo-->

        <div class="menu-body navbar-vertical tab-content" data-simplebar>            
            
            <div id="sub-dashboard" class="main-icon-menu-pane tab-pane" role="tabpanel" aria-labelledby="monev">
                <div class="title-box">
                    <h6 class="menu-title"><i class="ti ti-dashboard"></i>&nbsp;Dashboard</h6>
                </div>

                <div class="collapse navbar-collapse" id="sidebarCollapse">
                    <!-- Navigation -->
                    <ul class="navbar-nav">

                        <li class="nav-item">
                            <a class="nav-link" href="{{url('/home')}}"><i class="ti ti-list-numbers"></i>&nbsp;Main Dashboard</a>
                        </li><!--end nav-item-->
                        
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="ti ti-zoom-money"></i>&nbsp;Keuangan</a>
                        </li><!--end nav-item-->
                        
                        <!--end nav-item-->
                    </ul><!--end navbar-nav--->
                </div><!--end sidebarCollapse-->


                
            </div><!-- end Crypto -->
            
            @if((int) session('user')->user_level === 1)
            <div id="sub-datamaster" class="main-icon-menu-pane tab-pane" role="tabpanel" aria-labelledby="datamaster">

               
                    <div class="title-box">
                        <h6 class="menu-title"><i class="ti ti-database"></i>&nbsp;Data Master</h6>
                    </div>

                    <div class="collapse navbar-collapse" id="sidebarCollapse">
                        <!-- Navigation -->
                        <ul class="navbar-nav">

                            <li class="nav-item">
                                <a class="nav-link" href="{{url('/status-tl')}}"><i class="ti ti-table"></i>&nbsp;Status TL</a>
                            </li><!--end nav-item-->

                            <li class="nav-item">
                                <a class="nav-link" href="{{url('/jenis-lhp')}}"><i class="ti ti-table"></i>&nbsp;Jenis LHP</a>
                            </li><!--end nav-item-->

                            <li class="nav-item">
                                <a class="nav-link" href="{{url('/jenis-temuan')}}"><i class="ti ti-table"></i>&nbsp;Jenis Temuan</a>
                            </li><!--end nav-item-->

                            <li class="nav-item">
                                <a class="nav-link" href="{{url('/unor')}}"><i class="ti ti-table"></i>&nbsp;Unit Organisasi</a>
                            </li><!--end nav-item-->

                            <li class="nav-item">
                                <a class="nav-link" href="{{url('/satker')}}"><i class="ti ti-table"></i>&nbsp;Satuan Kerja</a>
                            </li><!--end nav-item-->

                            <li class="nav-item">
                                <a class="nav-link" href="{{url('/lokasi')}}"><i class="ti ti-table"></i>&nbsp;Lokasi / Wilayah</a>
                            </li><!--end nav-item-->
                            
                        </ul><!--end navbar-nav--->
                    </div><!--end sidebarCollapse-->
                
            </div><!-- end Crypto -->
            @endif

            <div id="sub-inquiry" class="main-icon-menu-pane tab-pane" role="tabpanel" aria-labelledby="monev">
                <div class="title-box">
                    <h6 class="menu-title"><i class="ti ti-searchh"></i>&nbsp;Data Inquiry</h6>
                </div>

                <div class="collapse navbar-collapse" id="sidebarCollapse">
                    <!-- Navigation -->
                    <ul class="navbar-nav">
                        
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="ti ti-search"></i>&nbsp;Inquiry</a>
                        </li><!--end nav-item-->                    

                        <!--end nav-item-->
                    </ul><!--end navbar-nav--->
                </div><!--end sidebarCollapse-->
                
            </div><!-- end Crypto -->
                       
            <div id="sub-monev" class="main-icon-menu-pane tab-pane" role="tabpanel" aria-labelledby="monev">
                
                @if((int) session('user')->user_level === 1)
                <div class="title-box">
                    <h6 class="menu-title"><i class="ti ti-list-check"></i>&nbsp;LHP</h6>
                </div>

                <div class="collapse navbar-collapse" id="sidebarCollapse">
                    <!-- Navigation -->
                    <ul class="navbar-nav">
                       
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="ti ti-file"></i>&nbsp;Data LHP</a>
                        </li><!--end nav-item-->
                       
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="ti ti-search"></i>&nbsp;Data Temuan</a>
                        </li><!--end nav-item-->
                       
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="ti ti-thumb-up"></i>&nbsp;Data Rekomendasi</a>
                        </li><!--end nav-item-->               
                       
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="ti ti-user-plus"></i>&nbsp;Plot Rekomendasi Satker</a>
                        </li><!--end nav-item-->                        

                        <!--end nav-item-->
                    </ul><!--end navbar-nav--->
                </div><!--end sidebarCollapse-->
                @endif

                <div class="title-box">
                    <h6 class="menu-title"><i class="ti ti-list-check"></i>&nbsp;Tindak Lanjut LHP</h6>
                </div>

                <div class="collapse navbar-collapse" id="sidebarCollapse">
                    <!-- Navigation -->
                    <ul class="navbar-nav">
                        @if((int) session('user')->user_level === 1 || (int) session('user')->user_level === 5)
                        <li class="nav-item">
                            <a class="nav-link" href="{{url('/level0')}}"><i class="ti ti-activity"></i>&nbsp;TL Dari Satker</a>
                        </li><!--end nav-item-->
                        @endif
                        

                        @if((int) session('user')->user_level === 1 || (int) session('user')->user_level === 2)
                        <li class="nav-item">
                            <a class="nav-link" href="#rencanaKegiatan" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarCharts">
                                <i class="ti ti-mail-forward"></i>&nbsp;Permohonan
                            </a>
                            <div class="collapse" id="rencanaKegiatan">
                                <ul class="nav flex-column sub-menu-custom">
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{url('/permohonan-uki')}}">Validasi UKI</a>
                                    </li><!--end nav-item-->
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{url('/permohonan-itjen')}}">Verifikasi ITJEN</a>
                                    </li><!--end nav-item--> 
                                </ul><!--end nav-->
                            </div>
                        </li>
                        <!--end nav-item-->
                        
                        @if((int) session('user')->user_level === 1 || (int) session('user')->user_level === 3)
                        <li class="nav-item">
                            <a class="nav-link" href="{{url('/proses-validasi-uki')}}"><i class="ti ti-check"></i>&nbsp;Proses Validasi UKI</a>
                        </li><!--end nav-item-->
                        @endif
                        
                        @if((int) session('user')->user_level === 1 || (int) session('user')->user_level === 4)
                        <li class="nav-item">
                            <a class="nav-link" href="{{url('/proses-verifikasi-itjen')}}"><i class="ti ti-checks"></i>&nbsp;Proses Verifikasi ITJEN</a>
                        </li><!--end nav-item-->                       
                        @endif

                        @if((int) session('user')->user_level === 1)
                        <li class="nav-item">
                            <a class="nav-link" href="#siptlProses" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarCharts">
                                <i class="ti ti-star"></i>&nbsp;Update Status SIPTL
                            </a>
                            <div class="collapse" id="siptlProses">
                                <ul class="nav flex-column sub-menu-custom">
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{url('/update-siptl')}}">SIPTL Baru</a>
                                    </li><!--end nav-item-->
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{url('/terupdate-siptl')}}">Edit SIPTL</a>
                                    </li><!--end nav-item--> 
                                </ul><!--end nav-->
                            </div>
                        </li>

                        @endif

                        <!--end nav-item-->
                    </ul><!--end navbar-nav--->
                </div><!--end sidebarCollapse-->
                
            </div><!-- end Crypto -->
           
            <div id="sub-laporan" class="main-icon-menu-pane tab-pane" role="tabpanel" aria-labelledby="laporan">
                <div class="title-box">
                    <h6 class="menu-title"><i class="ti ti-file-analytics"></i>&nbsp;Laporan</h6>
                </div>

                <div class="collapse navbar-collapse" id="sidebarCollapse">
                    <!-- Navigation -->
                    <ul class="navbar-nav">

                        <li class="nav-item">
                            <a class="nav-link" href="{{url('/procurement')}}"><i class="fa fa-cube"></i>&nbsp;SIPTL</a>
                            <a class="nav-link" href="{{url('/kontrak')}}"><i class="fa fa-coins"></i>&nbsp;Keuangan </a>
                        </li><!--end nav-item-->
                        
                        <!--end nav-item-->
                    </ul><!--end navbar-nav--->
                </div><!--end sidebarCollapse-->
            </div><!-- end Crypto -->
          
            @if((int) session('user')->user_level === 1)
            <div id="sub-utilitas" class="main-icon-menu-pane tab-pane" role="tabpanel"
                aria-labelledby="authentication-tab">
                <div class="title-box">
                    <h6 class="menu-title"><i class="ti ti-settings"></i>&nbsp;Setting</h6>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="{{url('/')}}/utilitas-user"><i class="fa fa-user-alt"></i>&nbsp;Registrasi User</a>
                        <a class="nav-link" href="{{url('/')}}/log-access"><i class="fa fa-history"></i>&nbsp;Access Log</a>
                        <a class="nav-link" href="{{url('/')}}/backup-latest"><i class="fa fa-database"></i>&nbsp;Backup Database</a>
                        <a class="nav-link" href="{{url('/')}}/utilitas-user-ganpass"><i class="ti ti-key"></i>&nbsp;Ganti Password</a>                        
                    </li>
                </ul><!--end nav-->
            </div><!-- end Authentication-->
            @endif
        </div>
        <!--end menu-body-->
    </div><!-- end main-menu-inner-->
</div>
<!-- end leftbar-tab-menu-->

@endsection