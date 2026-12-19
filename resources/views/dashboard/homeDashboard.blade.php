@extends('template.header')       
@section('content')    <!-- Page Content-->
<!-- Page-Title -->
<style>
    .nav-pills {
        width: 300px !important;
    }
    .nav-pills .nav-item.show .nav-link, .nav-pills .nav-link.active {
        background: #ef4d56;
        color: #fff;
        border-radius: 0;
    }
    
</style>
<style>
    .report-table {
        border-left: solid 1px #ccc !important;
    }
    .report-table tr td{
        font-size: 12px !important;
    }
    .report-table .theadLight th {
        color: #303e67;
        background-color: #a5b3c4;
        border-color: #e9ecf5;
        font-size: 12px !important;
    }

    /* Summary cards: keep the existing Metrica palette, but use a stable grid. */
    .tab-pane#profile-1 > .row.justify-content-center {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 16px;
        margin: 0 0 16px;
        align-items: stretch;
    }
    .tab-pane#profile-1 > .row.justify-content-center + .row.justify-content-center {
        grid-template-columns: repeat(6, minmax(0, 1fr));
    }
    .tab-pane#profile-1 > .row.justify-content-center > [class*="col-"] {
        width: auto;
        max-width: none;
        min-width: 0;
        padding: 0;
        margin: 0;
    }
    .tab-pane#profile-1 > .row.justify-content-center + .row.justify-content-center > [class*="col-"]:first-child {
        grid-column: span 2;
    }
    .tab-pane#profile-1 > .row.justify-content-center .card {
        height: 100%;
        min-height: 126px;
        margin-bottom: 0;
        border: 1px solid #e8ebf3;
        border-radius: 8px;
        box-shadow: 0 3px 12px rgba(48, 62, 103, .045);
    }
    .tab-pane#profile-1 > .row.justify-content-center .card-body {
        display: flex;
        align-items: center;
        padding: 18px 20px;
    }
    .tab-pane#profile-1 > .row.justify-content-center .card-body > .row {
        display: flex;
        align-items: center;
        flex-wrap: nowrap;
        width: 100%;
        margin: 0;
        gap: 12px;
    }
    .tab-pane#profile-1 > .row.justify-content-center .card-body > .row > div:first-child {
        flex: 1 1 auto;
        width: auto;
        min-width: 0;
        padding: 0;
    }
    .tab-pane#profile-1 > .row.justify-content-center .card-body > .row > div:last-child {
        flex: 0 0 48px;
        width: 48px;
        padding: 0;
    }
    .tab-pane#profile-1 > .row.justify-content-center .card-body p {
        line-height: 1.35;
    }
    .tab-pane#profile-1 > .row.justify-content-center .card-body p.fw-semibold {
        font-size: 15px !important;
    }
    .tab-pane#profile-1 > .row.justify-content-center .card-body h3 {
        margin: 6px 0 !important;
        font-size: clamp(24px, 2vw, 30px) !important;
        line-height: 1.15;
        white-space: nowrap;
    }
    .tab-pane#profile-1 > .row.justify-content-center .card-body .text-truncate {
        overflow: visible;
        text-overflow: clip;
        white-space: normal;
        font-size: 13px;
    }
    .tab-pane#profile-1 > .row.justify-content-center .thumb-md {
        width: 48px;
        height: 48px;
    }
    @media (max-width: 1399.98px) {
        .tab-pane#profile-1 > .row.justify-content-center,
        .tab-pane#profile-1 > .row.justify-content-center + .row.justify-content-center {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
        .tab-pane#profile-1 > .row.justify-content-center + .row.justify-content-center > [class*="col-"]:first-child {
            grid-column: span 1;
        }
    }
    @media (max-width: 767.98px) {
        .tab-pane#profile-1 > .row.justify-content-center,
        .tab-pane#profile-1 > .row.justify-content-center + .row.justify-content-center {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }
        .tab-pane#profile-1 > .row.justify-content-center .card-body {
            padding: 15px;
        }
    }
    @media (max-width: 479.98px) {
        .tab-pane#profile-1 > .row.justify-content-center,
        .tab-pane#profile-1 > .row.justify-content-center + .row.justify-content-center {
            grid-template-columns: minmax(0, 1fr);
        }
    }
</style>
<div class="row">
    <div class="col-sm-12">
        <div class="page-title-box">
            <div class="float-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">SIREKAPTL</a>
                    </li><!--end nav-item-->
                    <li class="breadcrumb-item active"><a href="#">Main Dashboard</a>
                    </li>
                </ol>
            </div>
        </div><!--end page-title-box-->
    </div><!--end col-->
</div>
<!-- end page title end breadcrumb -->




<!-- end page title end breadcrumb -->
<div class="row">
    <div class="col-lg-12 col-12 md-2">
        
        <ul class="nav nav-pills nav-justified" role="tablist">
            <li class="nav-item waves-effect waves-light">
                <a class="nav-link active" data-bs-toggle="tab" href="#profile-1" role="tab" aria-selected="false">PROGRES SIREKAP-TL</a>
            </li>

            <li class="nav-item waves-effect waves-light">
                <a class="nav-link" data-bs-toggle="tab" href="#home-1" role="tab" aria-selected="true">PROGRESS SIPTL</a>
            </li>
            
        </ul>
        

        <!-- Tab panes -->
        <div class="tab-content">

                    @php
                        $TOTAL_REKOMENDASI = 0;
                        $SS = 0;
                        $TPTD = 0;
                        $BS_SATKER = 0;
                        $BS_UKI = 0;
                        $BS_ITJEN = 0;
                        $BS_SIPTL = 0;
                        $BS = 0;
                        $BT_SATKER = 0;
                        $BT_UKI = 0;
                        $BT_ITJEN = 0;
                        $BT_SIPTL = 0;
                        $BT = 0;
                        $total_SemuaStatus = 0;
                        $persen_SemuaStatus = 0;
                    @endphp
                    
                    @foreach ($dataNew as $dt)
                        @php
                            $dt->BS = $dt->BS_SATKER + $dt->BS_UKI + $dt->BS_ITJEN + $dt->BS_SIPTL;

                            $TOTAL_REKOMENDASI = $TOTAL_REKOMENDASI + $dt->TOTAL_REKOMENDASI;
                            $SS = $SS + $dt->SS;
                            $TPTD = $TPTD + $dt->TPTD;
                            $BS_SATKER = $BS_SATKER + $dt->BS_SATKER;
                            $BS_UKI = $BS_UKI + $dt->BS_UKI;
                            $BS_ITJEN = $BS_ITJEN + $dt->BS_ITJEN;
                            $BS_SIPTL = $BS_SIPTL + $dt->BS_SIPTL;
                            $BS = $BS + $dt->BS;
                            $BT_SATKER = $BT_SATKER + $dt->BT_SATKER;
                            $BT_UKI = $BT_UKI + $dt->BT_UKI;
                            $BT_ITJEN = $BT_ITJEN + $dt->BT_ITJEN;
                            $BT_SIPTL = $BT_SIPTL + $dt->BT_SIPTL;
                            $BT = $BT + $dt->BT;
                        
                            $totalSemuaStatus = $dt->BS + $dt->BT;                                                
                            $total_SemuaStatus = $totalSemuaStatus + $total_SemuaStatus;

                            $persenSemuaStatus = number_format($totalSemuaStatus / $dt->TOTAL_REKOMENDASI, 2, ".", ",");
                            $persen_SemuaStatus = $persenSemuaStatus + $persen_SemuaStatus;
                        
                        @endphp
                            
                    @endforeach



            <div class="tab-pane p-3 active" id="profile-1" role="tabpanel">
                <p class="text-muted mb-0">

                    <div class="row justify-content-center">

                        <div class="col-md-6 col-lg-2">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row d-flex justify-content-center">
                                        <div class="col-6">
                                            <p class="mb-0 fw-semibold font-16">Total LHP</p>
                                            <h3 class="my-1 font-30 fw-bold">{{$totalLHP->total_lhp}}</h3>
                                        </div><!--end col-->
                                        <div class="col-6">
                                            <div class="d-flex justify-content-center align-items-center thumb-md bg-light-alt rounded-circle mx-auto">
                                                <i class="fa fa-check-square font-30 align-self-center text-muted"></i>
                                            </div>
                                        </div><!--end col-->
                                    </div><!--end row-->
                                </div><!--end card-body--> 
                            </div><!--end card--> 
                        </div> <!--end col-->

                        <div class="col-md-6 col-lg-2">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row d-flex justify-content-center">
                                        <div class="col-6">
                                            <p class="mb-0 fw-semibold font-16">Total Rekom.</p>
                                            <h3 class="my-1 font-30 fw-bold">{{$TOTAL_REKOMENDASI}}</h3>
                                        </div><!--end col-->
                                        <div class="col-6">
                                            <div class="d-flex justify-content-center align-items-center thumb-md bg-light-alt rounded-circle mx-auto">
                                                <i class="fa fa-check-square font-30 align-self-center text-muted"></i>
                                            </div>
                                        </div><!--end col-->
                                    </div><!--end row-->
                                </div><!--end card-body--> 
                            </div><!--end card--> 
                        </div> <!--end col-->

                        <div class="col-md-6 col-lg-2">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row d-flex justify-content-center">
                                        <div class="col-8">
                                            <p class="text-success mb-0 fw-semibold font-16">Total SS</p>
                                            <h3 class="my-1 font-30 fw-bold">{{$SS}}</h3>
                                            <p class="mb-0 text-truncate text-muted">Sudah Sesuai</p>
                                        </div><!--end col-->
                                        <div class="col-4">
                                            <div class="d-flex justify-content-center align-items-center thumb-md bg-light-alt rounded-circle mx-auto">
                                                <i class="mdi mdi-check-all font-30 align-self-center text-success"></i>
                                            </div>
                                        </div><!--end col-->
                                    </div><!--end row-->
                                </div><!--end card-body--> 
                            </div><!--end card--> 
                        </div> <!--end col--> 

                        <div class="col-md-6 col-lg-2">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row d-flex justify-content-center">
                                        <div class="col-8">
                                            <p class="text-warning mb-0 fw-semibold font-16">Total BS</p>
                                            <h3 class="my-1 font-30 fw-bold">{{$BS}}</h3>
                                            <p class="mb-0 text-truncate text-muted">Belum Sesuai</p>
                                        </div><!--end col-->
                                        <div class="col-4">
                                            <div class="d-flex justify-content-center align-items-center thumb-md bg-light-alt rounded-circle mx-auto">
                                                <i class="mdi mdi-exclamation-thick font-30 align-self-center text-warning"></i>
                                            </div>
                                        </div><!--end col-->
                                    </div><!--end row-->
                                </div><!--end card-body--> 
                            </div><!--end card--> 
                        </div> <!--end col-->
                        
                        <div class="col-md-6 col-lg-2">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row d-flex justify-content-center">
                                        <div class="col-8">
                                            <p class="text-danger mb-0 fw-semibold font-16">Total BT</p>
                                            <h3 class="my-1 font-30 fw-bold">{{$BT}}</h3>
                                            <p class="mb-0 text-truncate text-muted">Belum Ditindaklanjuti</p>
                                        </div><!--end col-->
                                        <div class="col-4">
                                            <div class="d-flex justify-content-center align-items-center thumb-md bg-light-alt rounded-circle mx-auto">
                                                <i class="fa fa-exclamation-triangle font-30 align-self-center text-danger"></i>
                                            </div>
                                        </div><!--end col-->
                                    </div><!--end row-->
                                </div><!--end card-body--> 
                            </div><!--end card--> 
                        </div> <!--end col-->

                        <div class="col-md-6 col-lg-2">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row d-flex justify-content-center">
                                        <div class="col-6">
                                            <p class="text-blue mb-0 fw-semibold font-16">Total TPTD</p>
                                            <h3 class="my-1 font-30 fw-bold">{{$TPTD}}</h3>
                                            <p class="mb-0 text-truncate text-muted">Tidak Dapat Ditindaklanjuti</p>
                                        </div><!--end col-->
                                        <div class="col-6">
                                            <div class="d-flex justify-content-center align-items-center thumb-md bg-light-alt rounded-circle mx-auto">
                                                <i class="fa fa-stop-circle font-30 align-self-center text-blue"></i>
                                            </div>
                                        </div><!--end col-->
                                    </div><!--end row-->
                                </div><!--end card-body--> 
                            </div><!--end card--> 
                        </div> <!--end col-->      
                    </div>


                    <div class="row justify-content-center">



                        <div class="col-md-4 col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row d-flex justify-content-center">
                                        <div class="col-8">
                                            <p class="text-success mb-0 fw-semibold font-16">Total Belum Selesai</p>
                                            <h3 class="my-1 font-30 fw-bold">{{$BS + $BT}}</h3>
                                        </div><!--end col-->
                                        <div class="col-4">
                                            <div class="d-flex justify-content-center align-items-center thumb-md bg-light-alt rounded-circle mx-auto">
                                                <i class="mdi mdi-check-all font-30 align-self-center text-success"></i>
                                            </div>
                                        </div><!--end col-->
                                    </div><!--end row-->
                                </div><!--end card-body--> 
                            </div><!--end card--> 
                        </div> <!--end col--> 

                        <div class="col-md-2 col-lg-2">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row d-flex justify-content-center">
                                        <div class="col-8">
                                            <p class="text-success mb-0 fw-semibold font-16">Proses UNOR / SATKER</p>
                                            <h3 class="my-1 font-30 fw-bold">{{$BS_SATKER + $BT_SATKER}}</h3>
                                        </div><!--end col-->
                                        <div class="col-4">
                                            <div class="d-flex justify-content-center align-items-center thumb-md bg-light-alt rounded-circle mx-auto">
                                                <i class="mdi mdi-office-building font-30 align-self-center text-success"></i>
                                            </div>
                                        </div><!--end col-->
                                    </div><!--end row-->
                                </div><!--end card-body--> 
                            </div><!--end card--> 
                        </div> <!--end col--> 

                        <div class="col-md-2 col-lg-2">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row d-flex justify-content-center">
                                        <div class="col-8">
                                            <p class="text-success mb-0 fw-semibold font-16">Proses UKI</p>
                                            <h3 class="my-1 font-30 fw-bold">{{$BS_UKI + $BT_UKI}}</h3>
                                        </div><!--end col-->
                                        <div class="col-4">
                                            <div class="d-flex justify-content-center align-items-center thumb-md bg-light-alt rounded-circle mx-auto">
                                                <i class="fa fa-building font-30 align-self-center text-success"></i>
                                            </div>
                                        </div><!--end col-->
                                    </div><!--end row-->
                                </div><!--end card-body--> 
                            </div><!--end card--> 
                        </div> <!--end col--> 

                        <div class="col-md-2 col-lg-2">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row d-flex justify-content-center">
                                        <div class="col-8">
                                            <p class="text-success mb-0 fw-semibold font-16">Proses ITJEN</p>
                                            <h3 class="my-1 font-30 fw-bold">{{$BS_ITJEN + $BT_ITJEN}}</h3>
                                        </div><!--end col-->
                                        <div class="col-4">
                                            <div class="d-flex justify-content-center align-items-center thumb-md bg-light-alt rounded-circle mx-auto">
                                                <i class="mdi mdi-collage font-30 align-self-center text-success"></i>
                                            </div>
                                        </div><!--end col-->
                                    </div><!--end row-->
                                </div><!--end card-body--> 
                            </div><!--end card--> 
                        </div> <!--end col--> 

                        <div class="col-md-2 col-lg-2">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row d-flex justify-content-center">
                                        <div class="col-8">
                                            <p class="text-success mb-0 fw-semibold font-16">Proses SIPTL</p>
                                            <h3 class="my-1 font-30 fw-bold">{{$BS_SIPTL + $BT_SIPTL}}</h3>
                                        </div><!--end col-->
                                        <div class="col-4">
                                            <div class="d-flex justify-content-center align-items-center thumb-md bg-light-alt rounded-circle mx-auto">
                                                <i class="mdi mdi-adjust font-30 align-self-center text-success"></i>
                                            </div>
                                        </div><!--end col-->
                                    </div><!--end row-->
                                </div><!--end card-body--> 
                            </div><!--end card--> 
                        </div> <!--end col--> 
   
                                                   
                    </div>

                    @if((int) session('user')->user_level === 5)
                    <div class="row">
                        <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <i class="ti ti-table"></i> List Rekomendasi Belum Selesai Berdasarkan Sifat LHP
                            </div><!--end card-header-->

                            <div class="card-body">    
                                <!-- Nav tabs -->
                                <ul class="nav nav-tabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link fw-semibold pt-0 active" data-bs-toggle="tab" href="#Project1_Tab_1" role="tab" aria-selected="true">Jenis LHP <span @if(count($dataPRSatkerByJenis) > 0) class="text-danger" @endif>({{count($dataPRSatkerByJenis)}})</span></a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link fw-semibold pt-0" data-bs-toggle="tab" href="#Project2_Tab" role="tab" aria-selected="false">Sifat Informasi Kerugian Negara <span @if(count($dataPRSatkerByIKN) > 0) class="text-danger" @endif>({{count($dataPRSatkerByIKN)}})</span></a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link fw-semibold pt-0" data-bs-toggle="tab" href="#Project3_Tab" role="tab" aria-selected="false">Sifat Administrasi <span @if(count($dataPRSatkerByAdministrasi) > 0) class="text-danger" @endif>({{count($dataPRSatkerByAdministrasi)}})</span></a>
                                    </li>
                                    
                                </ul>
                            </div><!--end card-body-->

                            <div class="card-body pt-0">
                                <!-- Tab panes -->
                                <div class="tab-content">
                                    <div class="tab-pane active" id="Project1_Tab_1" role="tabpanel">  
                                        <div class="row">
                                            <div class="table-responsive">
                                                <div class="text-end mb-2">
                                                    <button class="btn btn-primary btn-sm" onclick="exportTableToExcel('dataPRSatkerByJenis', 'dataPRSatkerByJenis.xls')">
                                                        <i class="fa fa-file-excel"></i> Excel
                                                    </button>
                                                </div>

                                                <table class="table table-bordered table-sm" id="dataPRSatkerByJenis">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>
                                                                No.
                                                            </th>
                                                            <th>
                                                                Tahun
                                                            </th>
                                                            <th>
                                                                Jenis LHP
                                                            </th>
                                                            <th>
                                                                No Reff IDT
                                                            </th>
                                                            <th>
                                                                Rekomendasi
                                                            </th>
                                                            <th>
                                                                Nomor LHP
                                                            </th>
                                                            <th>
                                                                Action
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>                                        
                                                        @foreach($dataPRSatkerByJenis as $item)
                                                        <tr>
                                                            <td>
                                                                {{$loop->index+1}}
                                                            </td>
                                                            <td>
                                                                {{$item->tahun_lhp_ips}}
                                                            </td>
                                                            <td>
                                                                {{$item->nama_jenis}}
                                                            </td>
                                                            <td>
                                                                {{$item->no_reff_idt}}
                                                            </td>
                                                            <td>
                                                                {{$item->rekomendasi}}
                                                            </td>
                                                            <td>
                                                                {{$item->nomor_lhp}}
                                                            </td>
                                                            <td>
                                                                <a href="javascript:void(0)" onclick="updateTL({{$item->id_rekomendasi}})" class="btn btn-blue btn-sm"><i class="ti ti-arrow-up-circle"></i> Update TL</a>
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div><!--end row-->
                                                                                
                                    </div><!--end tab-pane-->

                                    <div class="tab-pane" id="Project2_Tab" role="tabpanel">
                                        <div class="row">
                                            <div class="table-responsive">
                                                <div class="text-end mb-2">
                                                    <button class="btn btn-primary btn-sm" onclick="exportTableToExcel('dataPRSatkerByIKN', 'dataPRSatkerByIKN.xls')">
                                                        <i class="fa fa-file-excel"></i> Excel
                                                    </button>
                                                </div>

                                                <table class="table table-bordered table-sm" id="dataPRSatkerByIKN">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>
                                                                No.
                                                            </th>
                                                            <th>
                                                                Tahun
                                                            </th>
                                                            <th>
                                                                No Reff IDT
                                                            </th>
                                                            <th>
                                                                Nomor LHP
                                                            </th>
                                                            <th>
                                                                Nilai Rekomendasi (IDR)
                                                            </th>
                                                            <th>
                                                                Action
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>                                        
                                                        @foreach($dataPRSatkerByIKN as $item)
                                                        <tr>
                                                            <td>
                                                                {{$loop->index+1}}
                                                            </td>
                                                            <td>
                                                                {{$item->tahun_lhp_ips}}
                                                            </td>
                                                            <td>
                                                                {{$item->no_reff_idt}}
                                                            </td>
                                                            <td>
                                                                {{$item->nomor_lhp}}
                                                            </td>
                                                            <td>
                                                                {{number_format($item->nilai_rekomendasi_idr, 2, ',', '.')}}
                                                            </td>
                                                            <td>
                                                                <a href="javascript:void(0)" onclick="updateTL({{$item->id_rekomendasi}})" class="btn btn-blue btn-sm"><i class="ti ti-arrow-up-circle"></i> Update TL</a>
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div><!--end row-->                        
                                    </div><!--end tab-pane-->

                                    <div class="tab-pane" id="Project3_Tab" role="tabpanel">  
                                        <div class="row">
                                            <div class="table-responsive">
                                                <div class="text-end mb-2">
                                                    <button class="btn btn-primary btn-sm" onclick="exportTableToExcel('dataPRSatkerByAdministrasi', 'dataPRSatkerByAdministrasi.xls')">
                                                        <i class="fa fa-file-excel"></i> Excel
                                                    </button>
                                                </div>

                                                <table class="table table-bordered table-sm" id="dataPRSatkerByAdministrasi">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>
                                                                No.
                                                            </th>
                                                            <th>
                                                                Tahun
                                                            </th>
                                                            <th>
                                                                No Reff IDT
                                                            </th>
                                                            <th>
                                                                Nomor LHP
                                                            </th>
                                                            <th>
                                                                Action
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>                                        
                                                        @foreach($dataPRSatkerByAdministrasi as $item)
                                                        <tr>
                                                            <td>
                                                                {{$loop->index+1}}
                                                            </td>
                                                            <td>
                                                                {{$item->tahun_lhp_ips}}
                                                            </td>
                                                            <td>
                                                                {{$item->no_reff_idt}}
                                                            </td>
                                                            <td>
                                                                {{$item->nomor_lhp}}
                                                            </td>
                                                            <td>
                                                                <a href="javascript:void(0)" onclick="updateTL({{$item->id_rekomendasi}})" class="btn btn-blue btn-sm"><i class="ti ti-arrow-up-circle"></i> Update TL</a>
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div><!--end row-->                                                                
                                    </div><!--end tab-pane-->

                                </div>        
                            </div><!--end card-body-->
                        </div><!--end card-->
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <i class="ti ti-table"></i> List Rekomendasi Belum Selesai Berdasarkan Proses
                            </div><!--end card-header-->

                            <div class="card-body">    
                                <!-- Nav tabs -->
                                <ul class="nav nav-tabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link fw-semibold pt-0 active" data-bs-toggle="tab" href="#Project1_Tab_2" role="tab" aria-selected="true">Jenis LHP <span @if(count($dataPRSatkerByJenis) > 0) class="text-danger" @endif>({{count($dataPRSatkerByJenis)}})</span></a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link fw-semibold pt-0" data-bs-toggle="tab" href="#Project4_Tab" role="tab" aria-selected="false">Proses UNOR/Satker<span @if(count($dataPRSatkerByUNOR) > 0) class="text-danger" @endif>({{count($dataPRSatkerByUNOR)}})</span></a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link fw-semibold pt-0" data-bs-toggle="tab" href="#Project5_Tab" role="tab" aria-selected="false">Proses UKI <span @if(count($dataPRSatkerByUKI) > 0) class="text-danger" @endif>({{count($dataPRSatkerByUKI)}})</span></a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link fw-semibold pt-0" data-bs-toggle="tab" href="#Project6_Tab" role="tab" aria-selected="false">Proses ITJEN <span @if(count($dataPRSatkerByITJEN) > 0) class="text-danger" @endif>({{count($dataPRSatkerByITJEN)}})</span></a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link fw-semibold pt-0" data-bs-toggle="tab" href="#Project7_Tab" role="tab" aria-selected="false">Proses SIPTL <span @if(count($dataPRSatkerBySIPTL) > 0) class="text-danger" @endif>({{count($dataPRSatkerBySIPTL)}})</span></a>
                                    </li>
                                </ul>
                            </div><!--end card-body-->

                            <div class="card-body pt-0">
                                <!-- Tab panes -->
                                <div class="tab-content">
                                    <div class="tab-pane active" id="Project1_Tab_2" role="tabpanel">  
                                        <div class="row">
                                            <div class="table-responsive">
                                                <div class="text-end mb-2">
                                                    <button class="btn btn-primary btn-sm" onclick="exportTableToExcel('dataPRSatkerByJenis', 'dataPRSatkerByJenis.xls')">
                                                        <i class="fa fa-file-excel"></i> Excel
                                                    </button>
                                                </div>

                                                <table class="table table-bordered table-sm" id="dataPRSatkerByJenis">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>
                                                                No.
                                                            </th>
                                                            <th>
                                                                Tahun
                                                            </th>
                                                            <th>
                                                                Jenis LHP
                                                            </th>
                                                            <th>
                                                                No Reff IDT
                                                            </th>
                                                            <th>
                                                                Rekomendasi
                                                            </th>
                                                            <th>
                                                                Nomor LHP
                                                            </th>
                                                            <th>
                                                                Action
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>                                        
                                                        @foreach($dataPRSatkerByJenis as $item)
                                                        <tr>
                                                            <td>
                                                                {{$loop->index+1}}
                                                            </td>
                                                            <td>
                                                                {{$item->tahun_lhp_ips}}
                                                            </td>
                                                            <td>
                                                                {{$item->nama_jenis}}
                                                            </td>
                                                            <td>
                                                                {{$item->no_reff_idt}}
                                                            </td>
                                                            <td>
                                                                {{$item->rekomendasi}}
                                                            </td>
                                                            <td>
                                                                {{$item->nomor_lhp}}
                                                            </td>
                                                            <td>
                                                                <a href="javascript:void(0)" onclick="updateTL({{$item->id_rekomendasi}})" class="btn btn-blue btn-sm"><i class="ti ti-arrow-up-circle"></i> Update TL</a>
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div><!--end row-->
                                                                                
                                    </div><!--end tab-pane-->

                                    <div class="tab-pane" id="Project4_Tab" role="tabpanel">  
                                        <div class="row">  
                                            <div class="table-responsive">
                                                <div class="text-end mb-2">
                                                    <button class="btn btn-primary btn-sm" onclick="exportTableToExcel('dataPRSatkerByUNOR', 'dataPRSatkerByUNOR.xls')">
                                                        <i class="fa fa-file-excel"></i> Excel
                                                    </button>
                                                </div>
                                                
                                                <table class="table table-bordered table-sm" id="dataPRSatkerByUNOR">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>
                                                                No.
                                                            </th>
                                                            <th>
                                                                Tahun
                                                            </th>
                                                            <th>
                                                                No Reff IDT
                                                            </th>
                                                            <th>
                                                                Nomor LHP
                                                            </th>
                                                            <th>
                                                                Action
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>                                        
                                                        @foreach($dataPRSatkerByUNOR as $item)
                                                        <tr>
                                                            <td>
                                                                {{$loop->index+1}}
                                                            </td>
                                                            <td>
                                                                {{$item->tahun_lhp_ips}}
                                                            </td>
                                                            <td>
                                                                {{$item->no_reff_idt}}
                                                            </td>
                                                            <td>
                                                                {{$item->nomor_lhp}}
                                                            </td>
                                                            <td>
                                                                <a href="javascript:void(0)" onclick="updateTL({{$item->id_rekomendasi}})" class="btn btn-blue btn-sm"><i class="ti ti-arrow-up-circle"></i> Update TL</a>
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>                          
                                        </div><!--end row-->                                                                
                                    </div><!--end tab-pane-->

                                    <div class="tab-pane" id="Project5_Tab" role="tabpanel">  
                                        <div class="row">  
                                            <div class="table-responsive">
                                                <div class="text-end mb-2">
                                                    <button class="btn btn-primary btn-sm" onclick="exportTableToExcel('dataPRSatkerByUKI', 'dataPRSatkerByUKI.xls')">
                                                        <i class="fa fa-file-excel"></i> Excel
                                                    </button>
                                                </div>

                                                <table class="table table-bordered table-sm" id="dataPRSatkerByUKI">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>
                                                                No.
                                                            </th>
                                                            <th>
                                                                Tahun
                                                            </th>
                                                            <th>
                                                                No Reff IDT
                                                            </th>
                                                            <th>
                                                                Nomor LHP
                                                            </th>
                                                            <th>
                                                                Action
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>                                        
                                                        @foreach($dataPRSatkerByUKI as $item)
                                                        <tr>
                                                            <td>
                                                                {{$loop->index+1}}
                                                            </td>
                                                            <td>
                                                                {{$item->tahun_lhp_ips}}
                                                            </td>
                                                            <td>
                                                                {{$item->no_reff_idt}}
                                                            </td>
                                                            <td>
                                                                {{$item->nomor_lhp}}
                                                            </td>
                                                            <td>
                                                                <a href="javascript:void(0)" onclick="updateTL({{$item->id_rekomendasi}})" class="btn btn-blue btn-sm"><i class="ti ti-arrow-up-circle"></i> Update TL</a>
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>                           
                                        </div><!--end row-->                                                                
                                    </div><!--end tab-pane-->

                                    <div class="tab-pane" id="Project6_Tab" role="tabpanel">  
                                        <div class="row">    
                                            <div class="table-responsive">
                                                <div class="text-end mb-2">
                                                    <button class="btn btn-primary btn-sm" onclick="exportTableToExcel('dataPRSatkerByITJEN', 'dataPRSatkerByITJEN.xls')">
                                                        <i class="fa fa-file-excel"></i> Excel
                                                    </button>
                                                </div>

                                                <table class="table table-bordered table-sm" id="dataPRSatkerByITJEN">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>
                                                                No.
                                                            </th>
                                                            <th>
                                                                Tahun
                                                            </th>
                                                            <th>
                                                                No Reff IDT
                                                            </th>
                                                            <th>
                                                                Nomor LHP
                                                            </th>
                                                            <th>
                                                                Action
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>                                        
                                                        @foreach($dataPRSatkerByITJEN as $item)
                                                        <tr>
                                                            <td>
                                                                {{$loop->index+1}}
                                                            </td>
                                                            <td>
                                                                {{$item->tahun_lhp_ips}}
                                                            </td>
                                                            <td>
                                                                {{$item->no_reff_idt}}
                                                            </td>
                                                            <td>
                                                                {{$item->nomor_lhp}}
                                                            </td>
                                                            <td>
                                                                <a href="javascript:void(0)" onclick="updateTL({{$item->id_rekomendasi}})" class="btn btn-blue btn-sm"><i class="ti ti-arrow-up-circle"></i> Update TL</a>
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>                         
                                        </div><!--end row-->                                                                
                                    </div><!--end tab-pane-->

                                    <div class="tab-pane" id="Project7_Tab" role="tabpanel">  
                                        <div class="row">        
                                            <div class="table-responsive">
                                                <div class="text-end mb-2">
                                                    <button class="btn btn-primary btn-sm" onclick="exportTableToExcel('dataPRSatkerBySIPTL', 'dataPRSatkerBySIPTL.xls')">
                                                        <i class="fa fa-file-excel"></i> Excel
                                                    </button>
                                                </div>

                                                <table class="table table-bordered table-sm" id="dataPRSatkerBySIPTL">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>
                                                                No.
                                                            </th>
                                                            <th>
                                                                Tahun
                                                            </th>
                                                            <th>
                                                                No Reff IDT
                                                            </th>
                                                            <th>
                                                                Nomor LHP
                                                            </th>
                                                            <th>
                                                                Action
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>                                        
                                                        @foreach($dataPRSatkerBySIPTL as $item)
                                                        <tr>
                                                            <td>
                                                                {{$loop->index+1}}
                                                            </td>
                                                            <td>
                                                                {{$item->tahun_lhp_ips}}
                                                            </td>
                                                            <td>
                                                                {{$item->no_reff_idt}}
                                                            </td>
                                                            <td>
                                                                {{$item->nomor_lhp}}
                                                            </td>
                                                            <td>
                                                                <a href="javascript:void(0)" onclick="updateTL({{$item->id_rekomendasi}})" class="btn btn-blue btn-sm"><i class="ti ti-arrow-up-circle"></i> Update TL</a>
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>                     
                                        </div><!--end row-->                                                                
                                    </div><!--end tab-pane-->
                                </div>        
                            </div><!--end card-body-->
                        </div><!--end card-->
                        </div>
                    </div>


                    @else
                        <div class="row">
                            <div id="table-rekap-unor" class="col-lg-12 ">

                            </div>

                            @if((int) session('user')->user_level < 2)
                                        <div class="col-lg-8">
                                            <div class="card">
                                                <div class="card-header">
                                                    <div class="row align-items-center">
                                                        <div class="col">                      
                                                            <i class="ti ti-chart-arrows-vertical"></i> Posisi TL Per Unor/UKI                    
                                                        </div><!--end col-->
                                                        
                                                    </div>  <!--end row-->                                  
                                                </div><!--end card-header-->
                                                <div class="card-body">
                                                    <div class="mb-4">
                                                        <div id="chart-nilai-siptl" class="apex-charts"></div>
                                                    </div> 
                                                    
                                                </div><!--end card-body--> 
                                            </div><!--end card--> 
                                        </div><!--end col-->
                                    @endif
                        
                                    <div class="col-lg-4">
                                        <div class="card">
                                            <div class="card-header">
                                                <i class="ti ti-chart-pie"></i> Status Tindak Lanjut Rekomendasi Hasil Pemeriksaan (TLRHP)
                                            </div><!--end card-header-->
                                            <div class="card-body">
                                                <div class="">
                                                    <div id="apex_pie1" class="apex-charts"></div>
                                                </div>                                        
                                            </div><!--end card-body-->
                                        </div><!--end card-->
                                    </div><!--end col-->

                                    @if((int) session('user')->user_level === 5)
                                    <div class="col-lg-4">
                                        <div class="card">
                                            <div class="card-header">
                                                <i class="ti ti-chart-pie"></i> Chart Sifat Rekomendasi
                                            </div><!--end card-header-->
                                            <div class="card-body">
                                                <div class="">
                                                    <div id="apex_pie2" class="apex-charts"></div>
                                                </div>                                        
                                            </div><!--end card-body-->
                                        </div><!--end card-->
                                    </div><!--end col-->
                                    @endif
                        
                                    <div class="@if((int) session('user')->user_level < 2) col-lg-12 @else col-lg-4 @endif">
                                        <div class="card">
                                            <div class="card-header">
                                                <i class="ti ti-chart-area-line"></i> Chart Posisi TL Pertahun
                                            </div><!--end card-header-->
                                            <div class="card-body">
                                                <div class="chart-demo">
                                                    <div id="apex_area1" class="apex-charts"></div>
                                                </div>                                        
                                            </div><!--end card-body-->
                                        </div><!--end card-->
                                    </div><!--end col-->

                        </div>                    
                    @endif                    
                </p>
            </div>

            <div class="tab-pane p-3" id="home-1" role="tabpanel">
                <p class="text-muted mb-0">
                    
                    

                    <div class="row">
                        <div class="col-lg-12 col-12 md-2">
                            <div class="row">
                                @if((int) session('user')->user_level < 2 || (int) session('user')->user_level === 2)
                                    <div class="col-lg-8">
                                        <div class="card">
                                            <div class="card-header">
                                                <i class="ti ti-table"></i> Data Posisi Berdasarkan Status ({{date_format(date_create($lastUpdate->latest_update), "d M Y")}})
                                            </div><!-<!--end card-header-->
                                            <div class="card-body">
                                                <div class="table-responsive-sm">
                                                    <div class="text-end mb-2">
                                                        <button class="btn btn-primary btn-sm" onclick="exportTableToExcel('DataPosisiBerdasarkanStatus', 'DataPosisiBerdasarkanStatus.xls')">
                                                            <i class="fa fa-file-excel"></i> Excel
                                                        </button>
                                                    </div>

                                                    <table class="table table-bordered mb-0 table-bordered font-16 report-table" id="DataPosisiBerdasarkanStatus">
                                                        <thead class="theadLight">
                                                            <tr> 
                                                                <th rowspan="2" class="text-center">No.</th>                               
                                                                <th rowspan="2" class="text-center">Status</th>                                
                                                                <th colspan="2" class="text-center">Rekomendasi</th>                                
                                                                <th colspan="3" class="text-center">Nilai Rekomendasi</th>                           
                                                            </tr>
                                                            <tr>                                
                                                                <th class="text-center">JML</th>  
                                                                <th class="text-center">%</th>
                                                                <th class="text-center">IDR</th>
                                                                <th class="text-center">USD</th>
                                                                <th class="text-center">EURO</th>                          
                                                            </tr>
                                                        </thead>
                                                        @php                                    
                                                        $totalPersen = 0;
                                                        $totalIDR = 0;
                                                        $totalUSD = 0;
                                                        $totalEU = 0;  
                                                        $jumlah = 0; 
                                                        $persen = 0;  
                                                        @endphp
                                                        <tbody>
                                                            @foreach($dataRekap as $dt)
                                                            @php
                                                            $totalIDR = $totalIDR + $dt->nilai_rekomendasi_idr;
                                                            $totalUSD = $totalUSD + $dt->nilai_rekomendasi_usd;
                                                            $totalEU = $totalEU + $dt->nilai_rekomendasi_eu;
                                                            $jumlah = $jumlah + $dt->total;
                                                            $persen = $persen + $dt->persen;
                                                            @endphp
                                                            <tr>
                                                                <td>
                                                                    {{$loop->index+1}}.
                                                                </td>
                                                                <td>
                                                                    {{$dt->kode}}
                                                                </td>
                                                                <td class="text-end">
                                                                    {{$dt->total}}
                                                                </td>
                                                                <td class="text-end">
                                                                    {{number_format($dt->persen,2,".", ",")}}%
                                                                </td>
                                                                <td class="text-end">
                                                                    {{number_format($dt->nilai_rekomendasi_idr, 2, ".", ",")}}
                                                                </td>
                                                                <td class="text-end">
                                                                    {{number_format($dt->nilai_rekomendasi_usd, 2, ".", ",")}}
                                                                </td>
                                                                <td class="text-end">
                                                                    {{number_format($dt->nilai_rekomendasi_eu, 2, ".", ",")}}
                                                                </td>
                                                                
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                        <tfoot class="tfootLight">
                                                            <tr>
                                                                <td class="text-center">
                                                                    &nbsp;
                                                                </td>
                                                                <td class="text-center">
                                                                    &nbsp;
                                                                </td>
                                                                <td class="text-end">
                                                                    {{$jumlah}}
                                                                </td>
                                                                <td class="text-end">
                                                                    {{round(number_format($persen,2,".", ","))}}%
                                                                </td>
                                                                <td class="text-end">
                                                                    {{number_format($totalIDR, 2, ".", ",")}}
                                                                </td>
                                                                <td class="text-end">
                                                                    {{number_format($totalUSD, 2, ".", ",")}}
                                                                </td>
                                                                <td class="text-end">
                                                                    {{number_format($totalEU, 2, ".", ",")}}
                                                                </td>
                                                                
                                                            </tr>
                                                        </tfoot>
                                                    </table><!--end /table-->
                                
                                                    
                                                </div><!--end /tableresponsive-->                                  
                                            </div><!--end card-body-->
                                        </div> 
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="card">
                                            <div class="card-header">
                                                <i class="ti ti-chart-area-line"></i> Chart Posisi Berdasarkan Status ({{date_format(date_create($lastUpdate->latest_update), "d M Y")}})
                                            </div><!--end card-header-->
                                            <div class="card-body">
                                                <div class="chart-demo">
                                                    <div id="apex_area_rekap" class="apex-charts"></div>
                                                </div>                                        
                                            </div><!--end card-body-->
                                        </div><!--end card-->
                                    </div><!--end col-->
                                    
                                    <div class="col-lg-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <i class="ti ti-chart-area-line"></i> Laporan Rekapitulasi SIPTL Per Tahun
                                            </div><!--end card-header-->
                                            <div class="card-body">
                                                <div class="col-lg-12">                        
                                                    <div class="table-responsive-sm">
                                                        <div class="text-end mb-2">
                                                            <button class="btn btn-primary btn-sm" onclick="exportTableToExcel('tableTahun', 'LaporanRekapitulasiSIPTLPerTahun.xls')">
                                                                <i class="fa fa-file-excel"></i> Excel
                                                            </button>
                                                        </div>

                                                        <table class="table table-bordered mb-0 table-bordered font-16 report-table" id="tableTahun">
                                                            <thead class="theadLight">
                                                                <tr> 
                                                                    <th rowspan="3" class="text-center">No.</th>                               
                                                                    <th rowspan="3" class="text-center">Tahun Pemeriksaan</th>                 
                                                                    <th rowspan="3" class="text-center">Jumlah LHP</th>                 
                                                                    <th rowspan="3" class="text-center">Jumlah Rekomendasi</th>                                
                                                                    <th colspan="6" class="text-center">Sudah Selesai</th>                                      
                                                                    <th colspan="6" class="text-center">Belum Selesai</th>                               
                                                                </tr>
                                                                <tr>                                
                                                                    <th colspan="2" class="bg-success text-center text-white">SS</th>         
                                                                    <th colspan="2" class="bg-blue text-center text-white">TPTD</th>      
                                                                    <th rowspan="2" class="text-center">Total SS</th>   
                                                                    <th rowspan="2" class="text-center">%</th>  
                                                                    <th colspan="2" class="bg-warning text-center text-white">BS</th>         
                                                                    <th colspan="2" class="bg-danger text-center text-white">BT</th>      
                                                                    <th rowspan="2" class="text-center">Total BS</th>   
                                                                    <th rowspan="2" class="text-center">%</th>                               
                                                                </tr>
                                                                <tr>                                
                                                                    <th class="bg-success text-center text-white">JML</th>         
                                                                    <th class="bg-success text-center text-white">%</th>  
                                                                    <th class="bg-blue text-center text-white">JML</th>         
                                                                    <th class="bg-blue text-center text-white">%</th>                                                                
                                                                    <th class="bg-warning text-center text-white">JML</th>         
                                                                    <th class="bg-warning text-center text-white">%</th>  
                                                                    <th class="bg-danger text-center text-white">JML</th>         
                                                                    <th class="bg-danger text-center text-white">%</th>                                
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @php
                                                                    $total_rekomendasi = 0;
                                                                    $total_ss = 0;
                                                                    $total_lhp = 0;
                                                                    $total_tptd = 0;
                                                                    $total_selesai = 0;
                                                                    $total_bs = 0;
                                                                    $total_bt = 0;
                                                                    $total_belum_selesai = 0;
                                                                @endphp
                                                                @foreach($dataRekapSIPTL as $dt)
                                                                @php
                                                                    $total_rekomendasi = $total_rekomendasi + $dt->total_rekomendasi;
                                                                    $total_ss = $total_ss + $dt->total_ss;
                                                                    $total_lhp = $total_lhp + $dt->total_lhp;
                                                                    $total_tptd = $total_tptd + $dt->total_tptd;
                                                                    $total_selesai = $total_selesai + $dt->total_selesai;
                                                                    $total_bs = $total_bs + $dt->total_bs;
                                                                    $total_bt = $total_bt + $dt->total_bt;
                                                                    $total_belum_selesai = $total_belum_selesai +  $dt->total_belum_selesai;
                                                                @endphp
                                                                <tr>
                                                                    <td>
                                                                        {{$loop->index+1}}.
                                                                    </td>
                                                                    <td>
                                                                        {{$dt->tahun}}
                                                                    </td>
                                                                    <td class="text-end">
                                                                        {{$dt->total_lhp}}
                                                                    </td>
                                                                    <td class="text-end">
                                                                        {{$dt->total_rekomendasi}}
                                                                    </td>
                                                                    <td class="text-end">
                                                                        {{$dt->total_ss}}
                                                                    </td>
                                                                    <td class="text-end">
                                                                        {{number_format($dt->persen_ss, 2, ".", ",")}}%
                                                                    </td>
                                                                    <td class="text-end">
                                                                        {{$dt->total_tptd}}
                                                                    </td>
                                                                    <td class="text-end">
                                                                        {{number_format($dt->persen_tptd, 2, ".", ",")}}%
                                                                    </td>
                                                                    <td class="text-end">
                                                                        {{$dt->total_selesai}}
                                                                    </td>
                                                                    <td class="text-end">
                                                                        {{number_format($dt->persen_selesai, 2, ".", ",")}}%
                                                                    </td>
                                                                    <td class="text-end">
                                                                        {{$dt->total_bs}}
                                                                    </td>
                                                                    <td class="text-end">
                                                                        {{number_format($dt->persen_bs, 2, ".", ",")}}%
                                                                    </td>
                                                                    <td class="text-end">
                                                                        {{$dt->total_bt}}
                                                                    </td>
                                                                    <td class="text-end">
                                                                        {{number_format($dt->persen_bt, 2, ".", ",")}}%
                                                                    </td>
                                                                    <td class="text-end">
                                                                        {{$dt->total_belum_selesai}}
                                                                    </td>
                                                                    <td class="text-end">
                                                                        {{number_format($dt->persen_belum_selesai, 2, ".", ",")}}%
                                                                    </td>
                                                                </tr>
                                                                @endforeach
                                                                <tr>
                                                                    <td colspan="2" class="text-end text-bold"><strong>TOTAL</strong></td>
                                                                    <td class="text-end">
                                                                        <strong>{{$total_lhp}}
                                                                    </td></strong>
                                                                    <td class="text-end">
                                                                        <strong>{{$total_rekomendasi}}</strong>
                                                                    </td>
                                                                    <td class="text-end">
                                                                        <strong>{{$total_ss}}</strong>
                                                                    </td>
                                                                    <td class="text-end">
                                                                        <strong>{{number_format(($total_ss / $total_rekomendasi) * 100, 2, ".", ",")}}%</strong>
                                                                    </td>
                                                                    <td class="text-end">
                                                                        <strong>{{$total_tptd}}</strong>
                                                                    </td>
                                                                    <td class="text-end">
                                                                        <strong>{{number_format(($total_tptd / $total_rekomendasi) * 100, 2, ".", ",")}}%</strong>
                                                                    </td>
                                                                    <td class="text-end">
                                                                        <strong>{{$total_selesai}}</strong>
                                                                    </td>
                                                                    <td class="text-end">
                                                                        <strong>{{number_format(($total_selesai / $total_rekomendasi) * 100, 2, ".", ",")}}%</strong>
                                                                    </td>
                                                                    <td class="text-end">
                                                                        <strong>{{$total_bs}}</strong>
                                                                    </td>
                                                                    <td class="text-end">
                                                                        <strong>{{number_format(($total_bs / $total_rekomendasi) * 100, 2, ".", ",")}}%</strong>
                                                                    </td>
                                                                    <td class="text-end">
                                                                        <strong>{{$total_bt}}</strong>
                                                                    </td>
                                                                    <td class="text-end">
                                                                        <strong>{{number_format(($total_bt / $total_rekomendasi) * 100, 2, ".", ",")}}%</strong>
                                                                    </td>
                                                                    <td class="text-end">
                                                                        <strong>{{$total_belum_selesai}}</strong>
                                                                    </td>
                                                                    <td class="text-end">
                                                                        <strong>{{number_format(($total_belum_selesai / $total_rekomendasi) * 100, 2, ".", ",")}}%</strong>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table><!--end /table-->
                                    
                                                        
                                                    </div><!--end /tableresponsive-->
                                                </div>                        
                                            </div><!--end card -body-->
                                        </div>
                        
                                        
                                    </div><!--end col-->
                                    
                                
                                @elseif((int) session('user')->user_level == 5)
                                    <div class="col-lg-8">
                                        <div class="card">
                                            <div class="card-header">
                                                <i class="ti ti-table"></i> Data Posisi Berdasarkan Status (30 Oktober 2025)
                                            </div><!-<!--end card-header-->
                                            <div class="card-body">
                                                <div class="table-responsive-sm">
                                                    <div class="text-end mb-2">
                                                        <button class="btn btn-primary btn-sm" onclick="exportTableToExcel('DataPosisiBerdasarkanStatus2', 'DataPosisiBerdasarkanStatus.xls')">
                                                            <i class="fa fa-file-excel"></i> Excel
                                                        </button>
                                                    </div>

                                                    <table class="table table-bordered mb-0 table-bordered font-16 report-table" id="DataPosisiBerdasarkanStatus2">
                                                        <thead class="theadLight">
                                                            <tr> 
                                                                <th rowspan="2" class="text-center">No.</th>                               
                                                                <th rowspan="2" class="text-center">Status</th>                                
                                                                <th colspan="2" class="text-center">Rekomendasi</th>                                
                                                                <th colspan="3" class="text-center">Nilai Rekomendasi</th>                           
                                                            </tr>
                                                            <tr>                                
                                                                <th class="text-center">JML</th>  
                                                                <th class="text-center">%</th>
                                                                <th class="text-center">IDR</th>
                                                                <th class="text-center">USD</th>
                                                                <th class="text-center">EURO</th>                          
                                                            </tr>
                                                        </thead>
                                                        @php                                    
                                                        $totalPersen = 0;
                                                        $totalIDR = 0;
                                                        $totalUSD = 0;
                                                        $totalEU = 0;  
                                                        $jumlah = 0; 
                                                        $persen = 0;  
                                                        @endphp
                                                        <tbody>
                                                            @foreach($dataRekap as $dt)
                                                            @php
                                                            $totalIDR = $totalIDR + $dt->nilai_rekomendasi_idr;
                                                            $totalUSD = $totalUSD + $dt->nilai_rekomendasi_usd;
                                                            $totalEU = $totalEU + $dt->nilai_rekomendasi_eu;
                                                            $jumlah = $jumlah + $dt->total;
                                                            $persen = $persen + $dt->persen;
                                                            @endphp
                                                            <tr>
                                                                <td>
                                                                    {{$loop->index+1}}.
                                                                </td>
                                                                <td>
                                                                    {{$dt->kode}}
                                                                </td>
                                                                <td class="text-end">
                                                                    {{$dt->total}}
                                                                </td>
                                                                <td class="text-end">
                                                                    {{number_format($dt->persen,2,".", ",")}}%
                                                                </td>
                                                                <td class="text-end">
                                                                    {{number_format($dt->nilai_rekomendasi_idr, 2, ".", ",")}}
                                                                </td>
                                                                <td class="text-end">
                                                                    {{number_format($dt->nilai_rekomendasi_usd, 2, ".", ",")}}
                                                                </td>
                                                                <td class="text-end">
                                                                    {{number_format($dt->nilai_rekomendasi_eu, 2, ".", ",")}}
                                                                </td>
                                                                
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                        <tfoot class="tfootLight">
                                                            <tr>
                                                                <td class="text-center">
                                                                    &nbsp;
                                                                </td>
                                                                <td class="text-center">
                                                                    &nbsp;
                                                                </td>
                                                                <td class="text-end">
                                                                    {{$jumlah}}
                                                                </td>
                                                                <td class="text-end">
                                                                    {{round(number_format($persen,2,".", ","))}}%
                                                                </td>
                                                                <td class="text-end">
                                                                    {{number_format($totalIDR, 2, ".", ",")}}
                                                                </td>
                                                                <td class="text-end">
                                                                    {{number_format($totalUSD, 2, ".", ",")}}
                                                                </td>
                                                                <td class="text-end">
                                                                    {{number_format($totalEU, 2, ".", ",")}}
                                                                </td>
                                                                
                                                            </tr>
                                                        </tfoot>
                                                    </table><!--end /table-->
                                
                                                    
                                                </div><!--end /tableresponsive-->                                  
                                            </div><!--end card-body-->
                                        </div> 
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="card">
                                            <div class="card-header">
                                                <i class="ti ti-chart-area-line"></i> Chart Posisi Berdasarkan Status ({{date_format(date_create($lastUpdate->latest_update), "d M Y")}})
                                            </div><!--end card-header-->
                                            <div class="card-body">
                                                <div class="chart-demo">
                                                    <div id="apex_area_rekap" class="apex-charts"></div>
                                                </div>                                        
                                            </div><!--end card-body-->
                                        </div><!--end card-->
                                    </div><!--end col-->
                                    
                                    
                                @endif
                    
                                
                    
                            </div>
                        </div>
                    </div>
                </p>
            </div>
        </div> 
    </div>

    

    

    
</div><!--end row-->

<script src="{{asset('assets')}}/plugins/apexcharts/apexcharts.min.js"></script>
<script src="{{asset('assets')}}/plugins/apexcharts/irregular-data-series.js"></script>
<script src="{{asset('assets')}}/plugins/apexcharts/ohlc.js"></script>
<script>

function numberWithCommas(x) {
  return x.toString().replace(/\B(?<!\.\d*)(?=(\d{3})+(?!\d))/g, ",");
}
var options = {
  chart: {
      height: 400,
      type: 'bar',
      toolbar: {
          show: false
      },
  },
  plotOptions: {
      bar: {
          horizontal: false,
          endingShape: 'rounded',
          columnWidth: '80%',
      },
  },
  dataLabels: {
      enabled: true,
      background: {
          enabled: true,
          foreColor: "#ffffff",
          opacity: 1,
          borderWidth: 1,
          borderColor: "#ffffff",
          padding: 3
      },
      formatter: function (val) {
              return `${numberWithCommas(val)}`;
      },
      style: {
          fontSize: '12px',
          fontWeight: 700,
          colors: ["#111827"]
      }
  },
  colors: ["#08764f", "#c83946"],
  series: [{
        name: 'Sudah Selesai',
        data: [
            @php
            $totalSS = 0;
            $totalBS = 0;
            @endphp
            
            @foreach($dataNew as $dt)
            @php
                $statusSS = $dt->SS + $dt->TPTD;
                $totalSS = $statusSS + $totalSS;
            @endphp
            {{$statusSS}},
            @endforeach
        ]
  }, {
        name: 'Belum Selesai',
        data: [
            @foreach($dataNew as $dt)
            @php
                $statusBS = $dt->BS + $dt->BT;         
                $totalBS = $statusBS + $totalBS;
            @endphp
            {{$statusBS}},
            @endforeach
        ]
    }],
  xaxis: {
        categories: [
            @foreach($dataNew as $dt)
                '{{$dt->UNOR}}', 
            @endforeach
        ],    
  },
  legend: {
    show: true,
    position: 'bottom',
    horizontalAlign: 'center',
    verticalAlign: 'middle',
    floating: false,
    fontSize: '14px',
    offsetX: 0,
    offsetY: 6,
    
  },
  yaxis: {
      title: {
          text: ''
      },
      labels: {          
          formatter: (value) => { return `${numberWithCommas(value)}` },
      },
  },
  fill: {
      opacity: 1
  },
  tooltip: {
      y: {
          formatter: function (val) {
              return `${numberWithCommas(val)}`
          }
      }
  }
}
@if((int) session('user')->user_level < 2)
new ApexCharts(document.querySelector("#chart-nilai-siptl"),options).render();
@endif

var options = {
    chart: {
        height: 400,
        type: 'pie',
    }, 
    stroke: {
      show: true,
      width: 2,
      colors: ['transparent']
    },
    series: [{{$totalSS}}, {{$totalBS}}],
    labels: ["Sudah Selesai", "Belum Selesai"],
    dataLabels: {
        enabled: true,
        formatter: function (val, opts) {
            const total = opts.w.globals.seriesTotals.reduce((a, b) => a + b, 0);
            const value = opts.w.globals.series[opts.seriesIndex];
            return value + ' (' + val.toFixed(1) + '%)';
        }
    },
    colors: ["#22b783", '#ef4d56'],
    legend: {
        show: true,
        position: 'bottom',
        horizontalAlign: 'center',
        verticalAlign: 'middle',
        floating: false,
        fontSize: '14px',
        offsetX: 0,
        offsetY: 6
    },
    responsive: [{
        breakpoint: 600,
        options: {
            chart: {
                height: 240
            },
            legend: {
                show: true
            },
        }
    }]
} 
new ApexCharts(document.querySelector("#apex_pie1"),options).render();

@if((int) session('user')->user_level === 5)
var options = {
    chart: {
        height: 400,
        type: 'pie',
    }, 
    stroke: {
      show: true,
      width: 2,
      colors: ['transparent']
    },
    series: [{{count($dataPRSatkerByIKN)}}, {{count($dataPRSatkerByAdministrasi)}}],
    labels: ["Informasi Kerugian Negara", "Administratif"],
    colors: ["#ef4d56", '#22b783'],
    legend: {
        show: true,
        position: 'bottom',
        horizontalAlign: 'center',
        verticalAlign: 'middle',
        floating: false,
        fontSize: '14px',
        offsetX: 0,
        offsetY: 6
    },
    responsive: [{
        breakpoint: 600,
        options: {
            chart: {
                height: 240
            },
            legend: {
                show: false
            },
        }
    }]
} 
new ApexCharts(document.querySelector("#apex_pie2"),options).render();
@endif

var options = {
    chart: {
        height: 380,
        type: 'area',
        stacked: true,
        toolbar: {
            show: false,
            autoSelected: 'zoom'
        },
    },
    colors: ['#ef4d56', "#22b783"],
    dataLabels: {
        enabled: false
    },
    stroke: {
        curve: 'smooth',
        width: [3, 3],
        dashArray: [0, 1],
        lineCap: 'round'
    },
    grid: {
        borderColor: "#45404a2e",
        padding: {
            left: 0,
            right: 0
        },
        strokeDashArray: 0,
    },
    markers: {
        size: 0,
        hover: {
        size: 0
        }
    },
    series: [
        {
        name: 'Belum Selesai',
        data: [
            @foreach($dataPerTahun as $dt)
                {{$dt->total_belum_selesai}},
            @endforeach
        ],
        
    },
    {
        name: 'Sudah Selesai',
        data: [
            @foreach($dataPerTahun as $dt)
                {{$dt->total_selesai}},
            @endforeach
        ]
    }],
    
    xaxis: {
        type: 'month',
        categories: [
            @foreach($dataPerTahun as $dt)
            '{{$dt->tahun}}',
            @endforeach
        ],
        axisBorder: {
            show: true,
            color: '#45404a2e',
        },  
        axisTicks: {
            show: true,
            color: '#45404a2e',
        },                  
    },
    fill: {
        type: "gradient",
        gradient: {
        shadeIntensity: 1,
        opacityFrom: 0.4,
        opacityTo: 0.3,
        stops: [0, 90, 100]
        }
    },
    
    tooltip: {
        x: {
            format: 'dd/MM/yy HH:mm'
        },
    },
    legend: {
        position: 'top',
        horizontalAlign: 'right'
    },
}    
new ApexCharts(document.querySelector("#apex_area1"), options).render();

var options = {
    chart: {
        height: 320,
        type: 'pie',
    }, 
    stroke: {
      show: true,
      width: 2,
      colors: ['transparent']
    },
    series: [
        @foreach($dataRekap as $dt)
        {{$dt->total}},
        @endforeach    

    ],
    labels: [
        @foreach($dataRekap as $dt)
        "{{$dt->nama}}",
        @endforeach
    ],
    dataLabels: {
        enabled: true,
        formatter: function (val, opts) {
            const total = opts.w.globals.seriesTotals.reduce((a, b) => a + b, 0);
            const value = opts.w.globals.series[opts.seriesIndex];
            return value + ' (' + val.toFixed(1) + '%)';
        }
    },
    colors: [
            @foreach($dataRekap as $dt)
            "{{$dt->color_bg}}",
            @endforeach
        ],
    legend: {
        show: true,
        position: 'bottom',
        horizontalAlign: 'center',
        verticalAlign: 'middle',
        floating: false,
        fontSize: '14px',
        offsetX: 0,
        offsetY: 6
    },
    responsive: [{
        breakpoint: 600,
        options: {
            chart: {
                height: 240
            },
            legend: {
                show: false
            },
        }
    }]
  }
  
  const rekapChart = document.querySelector("#apex_area_rekap");
  if (rekapChart) {
      new ApexCharts(rekapChart, options).render();
  }

@if((int) session('user')->user_level === 5)
function updateTL(id_rekomendasi)
{
    popUp(site_url+"/list-tl/"+id_rekomendasi+"/{{session('user')->id_satker}}");
}
@endif

function loadListDocument()
{
    $.ajax({
        type: 'GET', 
        url : site_url+"/report-rekap-status-dashboard", 
        success : function (data) {
            $("#table-rekap-unor").html(data);
            
        }
    });
}
if($('#table-rekap-unor').length)
{
    loadListDocument();
}
</script>

@endsection
