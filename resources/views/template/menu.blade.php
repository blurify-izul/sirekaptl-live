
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
                        </a>
                    </li>

                    @if((int) session('user')->user_level === 1)
                    <li class="nav-item" data-bs-toggle="tooltip" data-bs-placement="right" title="Data Master" data-bs-trigger="hover">
                        <a href="#sub-datamaster" id="datamaster-tab" class="nav-link">
                            <i class="ti ti-database menu-icon"></i>
                        </a>
                    </li>
                    @endif

                    <li class="nav-item" data-bs-toggle="tooltip" data-bs-placement="right" title="Laporan Hasil Pemeriksaan" data-bs-trigger="hover">
                        <a href="#sub-monev" id="inventaris-tab" class="nav-link">
                            <i class="ti ti-list-check menu-icon"></i>
                        </a>
                    </li>

                    <li class="nav-item" data-bs-toggle="tooltip" data-bs-placement="right" title="Pencarian Data" data-bs-trigger="hover">
                        <a href="#sub-inquiry" id="inquiry-tab" class="nav-link">
                            <i class="ti ti-search menu-icon"></i>
                        </a>
                    </li>

                    <li class="nav-item" data-bs-toggle="tooltip" data-bs-placement="right" title="Laporan" data-bs-trigger="hover">
                        <a href="#sub-laporan" id="laporan-tab" class="nav-link">
                            <i class="ti ti-file-analytics menu-icon"></i>
                        </a>
                    </li>

                    @if((int) session('user')->user_level === 1)
                    <li class="nav-item" data-bs-toggle="tooltip" data-bs-placement="right" title="Settings" data-bs-trigger="hover">
                        <a href="#sub-utilitas" id="utilitas-tab" class="nav-link">
                            <i class="ti ti-settings menu-icon"></i>
                        </a>
                    </li>
                    @endif

                    <li class="nav-item" data-bs-toggle="tooltip" data-bs-placement="right" title="Logout" data-bs-trigger="hover">
                        <a href="javascript:void(0)" class="nav-link" onclick="logout();">
                            <i class="ti ti-logout menu-icon"></i>
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </div>

    <div class="main-menu-inner">
        <!-- LOGO -->
        <div class="topbar-left">
            <a href="{{url('/')}}" class="logo">
                <span>
                    <img src="{{ asset('assets') }}/images/logo-dark.png" alt="logo-large" class="logo-lg logo-dark">
                    <img src="{{ asset('assets') }}/images/logo.png" alt="logo-large" class="logo-lg logo-light">
                </span>
            </a>
        </div>

        <div class="menu-body navbar-vertical tab-content" data-simplebar>

            <!-- DASHBOARD -->
            <div id="sub-dashboard" class="main-icon-menu-pane tab-pane" role="tabpanel" aria-labelledby="monev">
                <div class="title-box">
                    <h6 class="menu-title"><i class="ti ti-dashboard"></i>&nbsp;Dashboard</h6>
                </div>

                <div class="collapse navbar-collapse" id="sidebarCollapse">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="{{url('/home')}}">Main Dashboard</a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- DATA MASTER -->
            @if((int) session('user')->user_level === 1)
            <div id="sub-datamaster" class="main-icon-menu-pane tab-pane" role="tabpanel" aria-labelledby="datamaster">
                <div class="title-box">
                    <h6 class="menu-title"><i class="ti ti-database"></i>&nbsp;Data Master</h6>
                </div>

                <div class="collapse navbar-collapse" id="sidebarCollapse">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="{{url('/status-tl')}}">Status TL</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{url('/jenis-lhp')}}">Jenis LHP</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{url('/jenis-temuan')}}">Jenis Temuan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{url('/tagging-temuan')}}">Tagging Temuan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{url('/itjen')}}">Inspektorat Jenderal</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{url('/unor')}}">Unit Organisasi</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{url('/satker')}}">Satuan Kerja</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{url('/master/jabatan')}}">Struktur Jabatan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{url('/lokasi')}}">Lokasi / Wilayah</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{url('/master/bank')}}">Bank Setoran</a>
                        </li>
                    </ul>
                </div>
            </div>
            @endif

            <!-- PENCARIAN DATA -->
            <div id="sub-inquiry" class="main-icon-menu-pane tab-pane" role="tabpanel" aria-labelledby="monev">
                <div class="title-box">
                    <h6 class="menu-title"><i class="ti ti-search"></i>&nbsp;Pencarian Data</h6>
                </div>

                <div class="collapse navbar-collapse" id="sidebarCollapse">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="{{url('/report/inquiry')}}">Pencarian Data</a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- LHP -->
            <div id="sub-monev" class="main-icon-menu-pane tab-pane" role="tabpanel" aria-labelledby="monev">

                @if((int) session('user')->user_level === 1)
                <div class="title-box">
                    <h6 class="menu-title"><i class="ti ti-list-check"></i>&nbsp;LHP</h6>
                </div>

                <div class="collapse navbar-collapse" id="sidebarCollapse">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="{{url('/data-lhp')}}">Data LHP</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{url('/data-temuan')}}">Data Temuan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{url('/data-rekomendasi')}}">Data Rekomendasi</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{url('/plot-rekom-satker')}}">Plot Rekomendasi Satker</a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link" href="{{url('/import-lhp')}}">Import LHP</a>
                        </li>
                    </ul>
                </div>
                @endif

                <div class="title-box">
                    <h6 class="menu-title"><i class="ti ti-list-check"></i>&nbsp;Tindak Lanjut LHP</h6>
                </div>

                <div class="collapse navbar-collapse" id="sidebarCollapse">
                    <ul class="navbar-nav">


                        @if((int) session('user')->user_level === 1)
                        <li class="nav-item">
                            <a class="nav-link" href="{{url('/module1')}}">Module 1</a>
                        </li>
                        @endif

                        <li class="nav-item">
                            <a class="nav-link" href="{{url('/module2')}}">Module 2</a>
                        </li>


                    </ul>
                </div>
            </div>

            <!-- LAPORAN -->
            <div id="sub-laporan" class="main-icon-menu-pane tab-pane" role="tabpanel" aria-labelledby="laporan">
                <div class="title-box">
                    <h6 class="menu-title"><i class="ti ti-file-analytics"></i>&nbsp;Laporan</h6>
                </div>

                <div class="collapse navbar-collapse" id="sidebarCollapse">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" onclick="popUp('{{url('/report-rekap-rekomendasi')}}')" href="#">Rekap Rekomendasi</a>

                            @if((int) session('user')->user_level === 1)
                            <a class="nav-link" onclick="popUp('{{url('/report-rekap-status')}}')" href="#">Rekap UNOR</a>
                            @endif

                            @if((int) session('user')->user_level !== 2)
                            <a class="nav-link" onclick="popUp('{{url('/report-rekap-siptl')}}')" href="#">Rekap SIPTL</a>
                            <a class="nav-link" href="{{url('/report/inquiry-irisan')}}">Laporan Tunggal &amp; Irisan</a>
                            @endif
                        </li>
                    </ul>
                </div>
            </div>

            <!-- SETTING -->
            @if((int) session('user')->user_level === 1)
            <div id="sub-utilitas" class="main-icon-menu-pane tab-pane" role="tabpanel" aria-labelledby="authentication-tab">
                <div class="title-box">
                    <h6 class="menu-title"><i class="ti ti-settings"></i>&nbsp;Setting</h6>
                </div>

                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="{{url('/')}}/utilitas-user">Registrasi User</a>
                        <a class="nav-link" href="{{url('/')}}/log-access">Access Log</a>
                        <a class="nav-link" href="{{url('/')}}/backup-latest">Backup Database</a>
                        <a class="nav-link" href="{{url('/')}}/utilitas-user-ganpass">Ganti Password</a>
                    </li>
                </ul>
            </div>
            @endif

        </div>
    </div>
</div>
@endsection
