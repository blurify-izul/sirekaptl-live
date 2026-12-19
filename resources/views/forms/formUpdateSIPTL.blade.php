@extends('template.headerblank')       
@section('content')    <!-- Page Content-->
<div class="page-content-tab page-content-popup">

    <div class="container-fluid">
       
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="col-lg-12">                        
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-lg-12 col-12 mb-2 mb-lg-0">
                                            <div class="form-group">
                                                <div class="row">

                                                    <div class="card-header">
                                                        <h5 class="card-title"> <i class="fas fa-bell font-14 text-blue"></i>  Informasi Rekomendasi</h5>
                                                    </div>
                                                    
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-sm-3">
                                                                <div class="nav flex-column nav-pills text-left" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                                                    <a class="nav-link waves-effect waves-light" id="v-pills-settings-tab" data-bs-toggle="pill" href="#v-pills-settings" role="tab" aria-controls="v-pills-settings" aria-selected="false">Info LHP</a>
                                                                    <a class="nav-link waves-effect waves-light" id="v-pills-profile-tab" data-bs-toggle="pill" href="#v-pills-profile" role="tab" aria-controls="v-pills-profile" aria-selected="false">Info Temuan</a>
                                                                    <a class="nav-link waves-effect waves-light active" id="v-pills-home-tab" data-bs-toggle="pill" href="#v-pills-home" role="tab" aria-controls="v-pills-home" aria-selected="true">Info Rekomendasi</a>
                                                                </div>
                                                            </div>
        
                                                            <div class="col-sm-9">
                                                                <div class="tab-content mo-mt-2" id="v-pills-tabContent">  
        
                                                                    <div class="tab-pane fade" id="v-pills-settings" role="tabpanel" aria-labelledby="v-pills-settings-tab">
                                                                        <p class="mb-0">
                                                                            <strong class="text-blue"><i class="fa fa-file"></i> Nomor LHP: {{$data->rekomendasi->temuan->lhp->nomor_lhp}}</strong>
                                                                            <br/>
                                                                            {!!$data->rekomendasi->temuan->lhp->description!!}
                                                                        </p>
                                                                    </div>
                                                                    <div class="tab-pane fade" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">
                                                                        <p class="mb-0">
                                                                            <strong class="text-blue"><i class="fa fa-file-alt"></i> Nomor Temuan: {{$data->rekomendasi->temuan->no_temuan}}</strong><br/>
                                                                            {!!$data->rekomendasi->temuan->temuan!!}
                                                                        </p>
                                                                    </div>
                                                                    <div class="tab-pane fade active show" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
                                                                        <p class="mb-0">
                                                                            <strong class="text-blue"><i class="fa fa-thumbs-up"></i> No Reff IDT: {{$data->rekomendasi->no_reff_idt}}</strong>, 
                                                                            <strong class="text-blue">SIFAT: </strong>
                                                                            <span class="badge badge-light bg-dark">
                                                                                @if($data->rekomendasi->is_setoran === "ya")
                                                                                    INFORMASI KERUGIAN NEGARA
                                                                                @else
                                                                                    ADMINISTRASI
                                                                                @endif
                                                                            </span>
                                                                            <br/>
                                                                            {!!$data->rekomendasi->rekomendasi!!}
                                                                            <br>
                                                                            
                                                                        </p>
                                                                        @if($data->rekomendasi->is_setoran === "ya")
                                                                        <p class="mt-0">
                                                                            <div class="col-lg-12 col-12 mb-0 mb-lg-0">
                                                                                <table class="table table-sm table-bordered">
                                                                                    <thead class="thead-light">
                                                                                        <tr>
                                                                                            <th class="text-left">Nilai Rekomendasi</th>
                                                                                            <th class="text-left">Nilai SS</th>
                                                                                            <th class="text-left">Nilai Yang Sedang Diproses</th>
                                                                                            <th class="text-left">Nilai Proses SIPTL</th>
                                                                                            <th class="text-left">Nilai Sisa</th>
                                                                                        </tr>                                                                                    
                                                                                    </thead>
                                                                                    <tbody>
                                                                                        <tr>
                                                                                            <td>Rp. {{number_format($reach->nilai_rekomendasi_idr, 2, ".", ",")}}</td>
                                                                                            <td>Rp. {{number_format($reach->nilai_ss_idr, 2, ".", ",")}}</td>
                                                                                            <td>Rp. {{number_format($reach->nilai_proses_idr, 2, ".", ",")}}</td>
                                                                                            <td>Rp. {{number_format($reach->nilai_siptl_idr, 2, ".", ",")}}</td>
                                                                                            <td>Rp. {{number_format($reach->nilai_rekomendasi_idr - ($reach->nilai_ss_idr + $reach->nilai_proses_idr + $reach->nilai_siptl_idr), 2, ".", ",")}}</td>
                                                                                        </tr>                                                                                    
                                                                                        <tr>
                                                                                            <td>$. {{number_format($reach->nilai_rekomendasi_usd, 2, ".", ",")}}</td>
                                                                                            <td>$. {{number_format($reach->nilai_ss_usd, 2, ".", ",")}}</td>
                                                                                            <td>$. {{number_format($reach->nilai_proses_usd, 2, ".", ",")}}</td>
                                                                                            <td>$. {{number_format($reach->nilai_siptl_usd, 2, ".", ",")}}</td>
                                                                                            <td>$. {{number_format($reach->nilai_rekomendasi_usd - ($reach->nilai_ss_usd + $reach->nilai_proses_usd + $reach->nilai_siptl_usd), 2, ".", ",")}}</td>
                                                                                        </tr>                                                                                     
                                                                                        <tr>
                                                                                            <td>&#8364;. {{number_format($reach->nilai_rekomendasi_eu, 2, ".", ",")}}</td>
                                                                                            <td>&#8364;. {{number_format($reach->nilai_ss_eu, 2, ".", ",")}}</td>
                                                                                            <td>&#8364;. {{number_format($reach->nilai_proses_eu, 2, ".", ",")}}</td>
                                                                                            <td>&#8364;. {{number_format($reach->nilai_siptl_eu, 2, ".", ",")}}</td>
                                                                                            <td>&#8364;. {{number_format($reach->nilai_rekomendasi_eu - ($reach->nilai_ss_eu + $reach->nilai_proses_eu + $reach->nilai_siptl_eu), 2, ".", ",")}}</td>
                                                                                        </tr> 
                                                                                    </tbody>
                                                                                </table>
                                                                            </div>    
                                                                        </p>
                                                                        @endif
                                                                        
                                                                    </div>
        
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="card-header">
                                                        <h5 class="card-title"> <i class="fas fa-info-circle font-14 text-blue"></i> Informasi TL Satker: ({{$satker->kode}}) {{$satker->nama}}</h5>
                                                    </div>
                                                        
                                                    <div class="card-body">   
                                                            
                                                        <!-- Nav tabs -->
                                                        <ul class="nav nav-tabs" role="tablist">
                                                            <li class="nav-item">
                                                                <a class="nav-link active" data-bs-toggle="tab" href="#home" role="tab" aria-selected="true"><i class="fa fa-user"></i> PIC Tindak Lanjut</a>
                                                            </li>

                                                            <li class="nav-item">
                                                                <a class="nav-link" data-bs-toggle="tab" href="#profile" role="tab" aria-selected="false"><i class="fa fa-forward"></i> Tindak Lanjut</a>
                                                            </li>   

                                                            @if($data->rekomendasi->is_setoran === "ya")                                        
                                                            <li class="nav-item">
                                                                <a class="nav-link" data-bs-toggle="tab" href="#settings" role="tab" aria-selected="false"><i class="fa fa-upload"></i> Bukti Setoran</a>
                                                            </li> 
                                                            @endif  

                                                            <li class="nav-item">
                                                                <a class="nav-link" data-bs-toggle="tab" href="#surat" role="tab" aria-selected="false"><i class="fa fa-check-circle"></i> Permohonan Validasi UKI &amp; Verifikasi ITJEN</a>
                                                            </li>
                                                        </ul>
                        
                                                        <!-- Tab panes -->
                                                        <div class="tab-content">
                                                            <div class="tab-pane p-3 active" id="home" role="tabpanel">
                                                                <div class="row">                                                                   

                                                                    <div class="col-lg-12 col-12 mb-0 mb-lg-0">
                                                                        <table class="table table-sm table-bordered mb-0 mb-lg-0">
                                                                            <thead class="thead-light">
                                                                                <tr>
                                                                                    <th style="width: 40px">No.</th>
                                                                                    <th style="width: 300px">NIP</th>
                                                                                    <th>Nama PIC</th>
                                                                                    <th>Jabatan</th>
                                                                                </tr>
                                                                            </thead>
                                                                            
                                                                            <tbody>
                                                                                @php
                                                                                $y=1;
                                                                                @endphp
                                                                                
                                                                                @if(!empty($edit))
                                                                                    @php
                                                                                    $pic = \App\Entity\PICTindakLanjut::where("id_ptl", $edit->id)->get();
                                                                                    $y = 0;
                                                                                    @endphp

                                                                                    @foreach($pic as $picItem)
                                                                                    @php
                                                                                    $y++;
                                                                                    @endphp
                                                                                    <tr id="rowCopy{{$y}}">
                                                                                        <td id="no_urut{{$y}}">{{$y}}.</td>
                                                                                        <td>
                                                                                            {{$picItem->nip}}
                                                                                        </td>
                                                                                        <td>
                                                                                            {{$picItem->nama_lengkap}}
                                                                                        </td>
                                                                                        <td>
                                                                                            {{$picItem->jabatan->jabatan}}
                                                                                        </td>
                                                                                    </tr>
                                                                                    @endforeach                                                                                
                                                                                @endif
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="tab-pane p-3" id="profile" role="tabpanel">
                                                                <div class="row">  
                                                                    <div class="col-lg-12 col-12 mb-0 mb-lg-0">
                                                                        <table class="table table-sm table-bordered mb-0 mb-lg-0">
                                                                            <thead class="thead-light">
                                                                                <tr>
                                                                                    <th>Judul Uraian</th>
                                                                                    <th>Tanggal TL</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td>@if(!empty($edit)){{$edit->judul_tl}}@endif</td>
                                                                                    <td>@if(!empty($edit)){{date_format(date_create($edit->tanggal_tl), "d/m/Y")}}@endif</td>
                                                                                </tr>
                                                                            </tbody>
                                                                            <thead class="thead-light">
                                                                                <tr>
                                                                                    <th>Jenis Setoran</th>
                                                                                    <th>File TL</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td>@if(!empty($edit)) @if($edit->setoran_bank === "ya") Setoran Bank @else Non Setoran / Administratif @endif @endif</td>
                                                                                    <td><a href="{{ asset('assets') }}/upload_file/{{$edit->file_tl}}" target="_blank">{{$edit->file_tl}}</a></td>
                                                                                </tr>
                                                                            </tbody>

                                                                            <thead class="thead-light">
                                                                                <tr>
                                                                                    <th>Uraian TL</th>
                                                                                    <th>Rencana Aksi</th>
                                                                                </tr>
                                                                            </thead>
                                                                            
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td>@if(!empty($edit)){{$edit->uraian_tl}}@endif</td>
                                                                                    <td>@if(!empty($edit)){{$edit->rencana_aksi}}@endif</td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>  
                                                                    </div>      
                                                                </div>
                                                            </div>  

                                                            @if($data->rekomendasi->is_setoran === "ya")
                                                                <div class="tab-pane p-3" id="settings" role="tabpanel">
                                                                    <div class="row">
                                                                        <div class="col-lg-12 col-12 mb-2 mb-lg-2">
                                                                            <div class="col-lg-12 col-12 mb-2 mb-lg-2">
            
                                                                                <div class="card">
            
                                                                                    <div class="card-header">
                                                                                        <div class="card-title font-12">
                                                                                            <i class="ti ti-zoom-money"></i> TL Bentuk Setoran
                                                                                        </div>
                                                                                    </div>
            
                                                                                    <div class="card-body">
                                                                                        <table class="table table-bordered table-sm table-striped tableSetoran">
                                                                                            <thead class="thead-light">
                                                                                                <tr>
                                                                                                    <th>No.</th>
                                                                                                    <th>NTPN</th>
                                                                                                    <th>Nilai TL ( Rp )</th>
                                                                                                    <th>Nilai TL (<i class="ti ti-currency-dollar"></i>)</th>
                                                                                                    <th>Nilai TL (<i class="ti ti-currency-euro"></i>)</th>
                                                                                                    <th>Bank Tujuan Setor</th>
                                                                                                    <th>File Bukti Setoran</th>
                                                                                                    <th>Catatan</th>
                                                                                                </tr>
                                                                                            </thead>
                                                                                            <tbody>
            
                                                                                                
                                                                                                @php
                                                                                                    $s = 0;
                                                                                                    $dataSetoran = \App\Entity\SetoranTindakLanjut::where("id_ptl", $edit->id)->where("jenis", "setoran")->with("bank")->get();
                                                                                                @endphp
                                                                                                @foreach($dataSetoran as $ds)
                                                                                                @php
                                                                                                $s++;                                                                                                
                                                                                                @endphp
                                                                                                <tr id="tableSetoranRow{{$s}}">                                                                                    
                                                                                                    <td id="noUrutSetoran{{$s}}">
                                                                                                        {{$s}}.
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        {{$ds->ntpn}}
                                                                                                    </td>                                                                                    
                                                                                                    <td class="text-end">
                                                                                                        {{number_format($ds->nilai_tl_idr, 2, ".", ",")}}
                                                                                                    </td>                                                                                   
                                                                                                    <td class="text-end">
                                                                                                        {{number_format($ds->nilai_tl_usd, 2, ".", ",")}}
                                                                                                    </td>                                                                                   
                                                                                                    <td class="text-end">
                                                                                                        {{number_format($ds->nilai_tl_eu, 2, ".", ",")}}
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        {{$ds->bank->nama}}
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        @if(!empty($ds->evidence_file))
                                                                                                        <a href="{{ asset('assets') }}/upload_file/{{$ds->evidence_file}}" target="_blank"><i class="ti ti-download"></i> {{$ds->evidence_file}}</a>
                                                                                                        @endif
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        {{$ds->description}}
                                                                                                    </td> 
                                                                                                </tr>
                                                                                                @endforeach
                                                                                                    
                                                                                                                                                                                        
                                                                                                @php
                                                                                                $s = 1;                                                                                                
                                                                                                @endphp
                                                                                            </tbody>
                                                                                        </table>
                                                                                        
                                                                                    </div>
                                                                                </div>
                                                                                
                                                                            </div>
            
                                                                            <div class="col-lg-12 col-12 mb-2 mb-lg-2">
            
                                                                                <div class="card">
                                                                                    <div class="card-header">
                                                                                        <div class="card-title font-12">
                                                                                            <i class="ti ti-file-info"></i> TL Bentuk Dokumen Pertanggungjawaban
                                                                                        </div>
                                                                                    </div>
            
                                                                                    <div class="card-body">
                                                                                        <table class="table table-bordered table-sm table-striped tableDokumen">
                                                                                            <thead class="thead-light">
                                                                                                <tr>
                                                                                                    <th>No.</th>
                                                                                                    <th>NTPN</th>
                                                                                                    <th>Nilai TL ( Rp )</th>
                                                                                                    <th>Nilai TL (<i class="ti ti-currency-dollar"></i>)</th>
                                                                                                    <th>Nilai TL (<i class="ti ti-currency-euro"></i>)</th>
                                                                                                    <th>File Dokumen Pertanggungjawaban</th>
                                                                                                    <th>Catatan</th>
                                                                                                </tr>
                                                                                            </thead>
                                                                                            <tbody>                                                                                
                                                                                                @php
                                                                                                    $s = 0;
                                                                                                    $dataDok = \App\Entity\SetoranTindakLanjut::where("id_ptl", $edit->id)->where("jenis", "dokumen")->get();
                                                                                                @endphp
                                                                                                
                                                                                                @foreach($dataDok as $ds)
                                                                                                @php
                                                                                                $s++;                                                                                                
                                                                                                @endphp
            
                                                                                                <tr id="tableDokumenRow{{$s}}">                                                                                    
                                                                                                    <td id="noUrutDokumen{{$s}}">
                                                                                                        {{$s}}.                                                                                                            
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        {{$ds->ntpn}}
                                                                                                    </td>                                                                                    
                                                                                                    <td class="text-end">
                                                                                                        {{number_format($ds->nilai_tl_idr, 2, ".", ",")}}
                                                                                                    </td>                                                                                   
                                                                                                    <td class="text-end">
                                                                                                        {{number_format($ds->nilai_tl_usd, 2, ".", ",")}}
                                                                                                    </td>                                                                                   
                                                                                                    <td class="text-end">
                                                                                                        {{number_format($ds->nilai_tl_eu, 2, ".", ",")}}
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        @if(!empty($ds->evidence_file))
                                                                                                        <a href="{{ asset('assets') }}/upload_file/{{$ds->evidence_file}}" target="_blank"><i class="ti ti-download"></i> {{$ds->evidence_file}}</a>
                                                                                                        @endif
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        {{$ds->description}}
                                                                                                    </td> 
                                                                                                </tr>
                                                                                                @endforeach
                                                                                                
                                                                                            </tbody>
                                                                                        </table>
                                                                                        
                                                                                    </div>
                                                                                </div>
            
                                                                                
                                                                                
                                                                            </div>
            
                                                                            <div class="col-lg-12 col-12 mb-2 mb-lg-2">
                                                                                
                                                                                <div class="card">
                                                                                    
                                                                                    <div class="card-header">
                                                                                        <div class="card-title font-12">
                                                                                            <i class="ti ti-puzzle"></i> TL Bentuk Perbaikan Pekerjaan / Adendum
                                                                                        </div>
                                                                                    </div>
            
                                                                                    <div class="card-body">
                                                                                        <table class="table table-bordered table-sm table-striped tablePerbaikan">
                                                                                            <thead class="thead-light">
                                                                                                <tr>
                                                                                                    <th>No.</th>
                                                                                                    <th>NTPN</th>
                                                                                                    <th>Nilai TL ( Rp )</th>
                                                                                                    <th>Nilai TL (<i class="ti ti-currency-dollar"></i>)</th>
                                                                                                    <th>Nilai TL (<i class="ti ti-currency-euro"></i>)</th>
                                                                                                    <th>File Dokumen Perbaikan</th>
                                                                                                    <th>Catatan</th>
                                                                                                </tr>
                                                                                            </thead>
                                                                                            <tbody>
                                                                                                @php
                                                                                                    $s = 0;
                                                                                                    $dataBaik = \App\Entity\SetoranTindakLanjut::where("id_ptl", $edit->id)->where("jenis", "perbaikan")->get();
                                                                                                @endphp
            
                                                                                                @foreach($dataBaik as $ds)
                                                                                                @php
                                                                                                $s++;                                                                                                
                                                                                                @endphp
                                                                                                <tr id="tablePerbaikanRow{{$s}}">                                                                                    
                                                                                                    <td id="noUrutPerbaikan{{$s}}">
                                                                                                        {{$s}}.
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        {{$ds->ntpn}}
                                                                                                    </td>                                                                                    
                                                                                                    <td class="text-end">
                                                                                                        {{number_format($ds->nilai_tl_idr, 2, ".", ",")}}
                                                                                                    </td>                                                                                   
                                                                                                    <td class="text-end">
                                                                                                        {{number_format($ds->nilai_tl_usd, 2, ".", ",")}}
                                                                                                    </td>                                                                                   
                                                                                                    <td class="text-end">
                                                                                                        {{number_format($ds->nilai_tl_eu, 2, ".", ",")}}
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        @if(!empty($ds->evidence_file))
                                                                                                        <a href="{{ asset('assets') }}/upload_file/{{$ds->evidence_file}}" target="_blank"><i class="ti ti-download"></i> {{$ds->evidence_file}}</a>
                                                                                                        @endif
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        {{$ds->description}}
                                                                                                    </td> 
                                                                                                </tr>
                                                                                                @endforeach
                                                                                                
                                                                                            </tbody>
                                                                                        </table>
                                                                                    
                                                                                    </div>
            
                                                                                </div>
                                                                                
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    
                                                                </div>
                                                            @endif

                                                            <div class="tab-pane p-3" id="surat" role="tabpanel">
                                                                <div class="row">
                                                                    <div class="col-lg-12 col-12 mb-2 mb-lg-2">
                                                                        <table class="table table-sm table-bordered">
                                                                            <thead class="thead-light">
                                                                                <tr>
                                                                                    <th colspan="4">Permohonan Validasi UKI</th>
                                                                                </tr>                                                                                
                                                                            </thead>
                                                                            <thead class="thead-light">
                                                                                <tr>
                                                                                    <th>Tanggal</th>
                                                                                    <th>No. Surat</th>
                                                                                    <th>Uraian</th>
                                                                                    <th>File Permohonan</th>
                                                                                </tr>                                                                                
                                                                            </thead>
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td>{{date_format(date_create($edit->tanggal_permohonan_uki), "d/m/Y")}}</td>
                                                                                    <td>{{$edit->no_surat_permohonan_uki}}</td>
                                                                                    <td>{!!$edit->uraian_permohonan_uki!!}</td>
                                                                                    <td><a href="{{ asset('assets') }}/upload_file/{{$edit->file_permohonan_uki}}" target="_blank"><i class="ti ti-download"></i> {{$edit->file_permohonan_uki}}</a></td>
                                                                                </tr>
                                                                            </tbody>

                                                                            <thead class="thead-light">
                                                                                <tr>
                                                                                    <th colspan="4">Permohonan Verifikasi ITJEN</th>
                                                                                </tr>                                                                                
                                                                            </thead>
                                                                            <thead class="thead-light">
                                                                                <tr>
                                                                                    <th>Tanggal</th>
                                                                                    <th>No. Surat</th>
                                                                                    <th>Uraian</th>
                                                                                    <th>File Permohonan</th>
                                                                                </tr>                                                                                
                                                                            </thead>
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td>{{date_format(date_create($edit->tanggal_permohonan_itjen), "d/m/Y")}}</td>
                                                                                    <td>{{$edit->no_surat_permohonan_itjen}}</td>
                                                                                    <td>{!!$edit->uraian_permohonan_itjen!!}</td>
                                                                                    <td><a href="{{ asset('assets') }}/upload_file/{{$edit->file_permohonan_itjen}}" target="_blank"><i class="ti ti-download"></i> {{$edit->file_permohonan_itjen}}</a></td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>

                                                                </div>

                                                            </div>
                                                        </div>   
                                                    
                                                    </div>


                                                    <div class="card-header">
                                                        <h5 class="card-title"> <i class="fas fa-check font-14 text-blue"></i> Update Status SIPTL</h5>
                                                    </div>
                                                    

                                                    <form action="{{url('/')}}/update-siptl-save" method="POST" enctype="multipart/form-data" id="form-entry">
                                                        
                                                        <input type="hidden" name="id" id="id" value="@if(!empty($edit)){{$edit->id}}@endif">
                                                        @csrf

                                                        <div class="form-group">
                                                            <div class="row">
                                                                <div class="col-lg-12 col-12 mb-2 mb-lg-0">
                                                                    <div class="row">                                                                       
                                                                        

                                                                        <div class="col-lg-12 col-12 mb-2 mb-lg-2">
                                                                            <label for="projectName" class="form-label">Nilai ITJEN:</label>
                                                                            
                                                                            @if($data->rekomendasi->is_setoran === "ya") 
                                                                            <table class="table table-bordered table-sm table-striped tableSetoran">
                                                                                <thead class="thead-light">
                                                                                    <tr>
                                                                                        <th>No.</th>
                                                                                        <th>NTPN</th>
                                                                                        <th>Nilai ITJEN ( Rp )</th>
                                                                                        <th>Nilai ITJEN (<i class="ti ti-currency-dollar"></i>)</th>
                                                                                        <th>Nilai ITJEN (<i class="ti ti-currency-euro"></i>)</th>
                                                                                        <th>Bank Tujuan Setor</th>
                                                                                        <th>File Bukti</th>
                                                                                        <th>Catatan (jika perlu)</th>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <th colspan="8">
                                                                                            <i class="ti ti-zoom-money"></i> TL Bentuk Setoran
                                                                                        </th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
    
                                                                                    @if(!empty($edit))
                                                                                        @php
                                                                                            $s = 0;
                                                                                            $dataSetoran = \App\Entity\SetoranTindakLanjut::where("id_ptl", $edit->id)->where("jenis", "setoran")->get();
                                                                                        @endphp
    
                                                                                        @if(count($dataSetoran) > 0)
                                                                                            @foreach($dataSetoran as $ds)
                                                                                                @php
                                                                                                $s++;                                                                                                
                                                                                                @endphp
                                                                                                <tr id="tableSetoranRow{{$s}}">                                                                                    
                                                                                                    <td id="noUrutSetoran{{$s}}">
                                                                                                        {{$s}}.
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <input type="hidden" name="setoran_id{{$s}}" id="setoran_id{{$s}}" value="{{$ds->id}}">
                                                                                                        <input type="text" class="form-control form-control-sm" id="ntpn_setoran{{$s}}" name="ntpn_setoran{{$s}}" value="{{$ds->ntpn}}">
                                                                                                    </td>                                                                                    
                                                                                                    <td>
                                                                                                        <input type="text" class="form-control form-control-sm" pattern="^\$\d{1,3}(,\d{3})*(\.\d+)?$" data-type="currency" class="form-contdol form-contdol-sm" id="nilai_tl_setoran_idr{{$s}}" name="nilai_tl_setoran_idr{{$s}}" value="{{number_format($ds->nilai_uki_idr, 2, ".", ",")}}">
                                                                                                    </td>                                                                                   
                                                                                                    <td>
                                                                                                        <input type="text" class="form-control form-control-sm" pattern="^\$\d{1,3}(,\d{3})*(\.\d+)?$" data-type="currency" class="form-contdol form-contdol-sm" id="nilai_tl_setoran_usd{{$s}}" name="nilai_tl_setoran_usd{{$s}}" value="{{number_format($ds->nilai_uki_usd, 2, ".", ",")}}">
                                                                                                    </td>                                                                                   
                                                                                                    <td>
                                                                                                        <input type="text" class="form-control form-control-sm" pattern="^\$\d{1,3}(,\d{3})*(\.\d+)?$" data-type="currency" class="form-contdol form-contdol-sm" id="nilai_tl_setoran_eu{{$s}}" name="nilai_tl_setoran_eu{{$s}}" value="{{number_format($ds->nilai_uki_eu, 2, ".", ",")}}">
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <select class="form-select form-select-sm" id="id_bank_setoran{{$s}}" name="id_bank_setoran{{$s}}">
                                                                                                            @foreach($bank as $dt)
                                                                                                                <option value="{{$dt->id}}" data-subtext="{{$dt->nama}}" @if(!empty($edit) && $ds->id_bank === $dt->id) selected @endif>{{$dt->nama}}</option>
                                                                                                            @endforeach
                                                                                                        </select>
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <input type="file" class="form-control form-control-sm" id="file_setoran{{$s}}" name="file_setoran{{$s}}" aria-label="Upload">
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <input type="text" class="form-control form-control-sm" id="catatan_setoran{{$s}}" name="catatan_setoran{{$s}}" value="{{$ds->description}}">
                                                                                                    </td> 
                                                                                                </tr>
                                                                                            @endforeach
                                                                                        @endif
                                                                                    @endif
                                                                                </tbody>
                                                                                <thead class="thead-light">
                                                                                    <tr>
                                                                                        <th colspan="8">
                                                                                            <input type="hidden" name="jumlahRowSetoran" id="jumlahRowSetoran" value="{{$s}}">
                                                                                            <i class="ti ti-file-info"></i> TL Bentuk Dokumen Pertanggungjawaban
                                                                                        </th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    @if(!empty($edit))
                                                                                        @php
                                                                                            $s = 0;
                                                                                            $dataDok = \App\Entity\SetoranTindakLanjut::where("id_ptl", $edit->id)->where("jenis", "dokumen")->get();
                                                                                            //dd($dataDok);
                                                                                        @endphp
    
    
                                                                                        @if(count($dataDok) > 0)
                                                                                    
                                                                                            @foreach($dataDok as $ds)
                                                                                            @php
                                                                                            $s++;                                                                                                
                                                                                            @endphp
    
                                                                                            <tr id="tableDokumenRow{{$s}}">                                                                                    
                                                                                                <td id="noUrutDokumen{{$s}}">
                                                                                                    {{$s}}.                                                                                                            
                                                                                                </td>
                                                                                                <td>
                                                                                                    <input type="hidden" name="dokumen_id{{$s}}" id="dokumen_id{{$s}}" value="{{$ds->id}}">
                                                                                                    <input type="text" class="form-control form-control-sm" id="ntpn_dokumen{{$s}}" name="ntpn_dokumen{{$s}}" readonly value="0" value="{{$ds->ntpn}}">
                                                                                                </td>                                                                                    
                                                                                                <td>
                                                                                                    <input type="text" class="form-control form-control-sm" pattern="^\$\d{1,3}(,\d{3})*(\.\d+)?$" data-type="currency" class="form-contdol form-contdol-sm" id="nilai_tl_dokumen_idr{{$s}}" name="nilai_tl_dokumen_idr{{$s}}" value="{{number_format($ds->nilai_uki_idr, 2, ".", ",")}}">
                                                                                                </td>                                                                                   
                                                                                                <td>
                                                                                                    <input type="text" class="form-control form-control-sm" pattern="^\$\d{1,3}(,\d{3})*(\.\d+)?$" data-type="currency" class="form-contdol form-contdol-sm" id="nilai_tl_dokumen_usd{{$s}}" name="nilai_tl_dokumen_usd{{$s}}" value="{{number_format($ds->nilai_uki_usd, 2, ".", ",")}}">
                                                                                                </td>                                                                                   
                                                                                                <td>
                                                                                                    <input type="text" class="form-control form-control-sm" pattern="^\$\d{1,3}(,\d{3})*(\.\d+)?$" data-type="currency" class="form-contdol form-contdol-sm" id="nilai_tl_dokumen_eu{{$s}}" name="nilai_tl_dokumen_eu{{$s}}" value="{{number_format($ds->nilai_uki_eu, 2, ".", ",")}}">
                                                                                                </td>
                                                                                                <td>
                                                                                                    -
                                                                                                </td>
                                                                                                <td>
                                                                                                    <input type="file" class="form-control form-control-sm" id="file_dokumen1" name="file_dokumen1" aria-label="Upload">
                                                                                                </td>
                                                                                                <td>
                                                                                                    <input type="text" class="form-control form-control-sm" id="catatan_dokumen{{$s}}" name="catatan_dokumen{{$s}}" value="{{$ds->description}}">
                                                                                                </td> 
                                                                                                
                                                                                            </tr>
                                                                                            @endforeach
                                                                                        @endif
    
                                                                                    
                                                                                    @endif
                                                                                </tbody>
                                                                                <thead class="thead-light">
                                                                                    <tr>
                                                                                        <th colspan="8">
                                                                                            <input type="hidden" name="jumlahRowDokumen" id="jumlahRowDokumen" value="{{$s}}">
                                                                                            <i class="ti ti-puzzle"></i> TL Bentuk Perbaikan Pekerjaan / Adendum
                                                                                        </th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    
                                                                                    @if(!empty($edit))
                                                                                        @php
                                                                                            $s = 0;
                                                                                            $dataBaik = \App\Entity\SetoranTindakLanjut::where("id_ptl", $edit->id)->where("jenis", "perbaikan")->get();
                                                                                            //dd($dataDok);
                                                                                        @endphp
    
                                                                                        @if(count($dataBaik) > 0)
                                                                                            @foreach($dataBaik as $ds)
                                                                                                @php
                                                                                                $s++;                                                                                                
                                                                                                @endphp
                                                                                                <tr id="tablePerbaikanRow{{$s}}">                                                                                    
                                                                                                    <td id="noUrutPerbaikan{{$s}}">
                                                                                                        {{$s}}.
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <input type="hidden" name="perbaikan_id{{$s}}" id="perbaikan_id{{$s}}" value="{{$ds->id}}">
                                                                                                        <input type="text" class="form-control form-control-sm" id="ntpn_perbaikan{{$s}}" name="ntpn_perbaikan{{$s}}" readonly  value="{{$ds->ntpn}}">
                                                                                                    </td>                                                                                    
                                                                                                    <td>
                                                                                                        <input type="text" class="form-control form-control-sm" pattern="^\$\d{1,3}(,\d{3})*(\.\d+)?$" data-type="currency" class="form-contdol form-contdol-sm" id="nilai_tl_perbaikan_idr{{$s}}" name="nilai_tl_perbaikan_idr{{$s}}"  value="{{number_format($ds->nilai_uki_idr, 2, ".", ",")}}">
                                                                                                    </td>                                                                                   
                                                                                                    <td>
                                                                                                        <input type="text" class="form-control form-control-sm" pattern="^\$\d{1,3}(,\d{3})*(\.\d+)?$" data-type="currency" class="form-contdol form-contdol-sm" id="nilai_tl_perbaikan_usd{{$s}}" name="nilai_tl_perbaikan_usd{{$s}}"  value="{{number_format($ds->nilai_uki_usd, 2, ".", ",")}}">
                                                                                                    </td>                                                                                   
                                                                                                    <td>
                                                                                                        <input type="text" class="form-control form-control-sm" pattern="^\$\d{1,3}(,\d{3})*(\.\d+)?$" data-type="currency" class="form-contdol form-contdol-sm" id="nilai_tl_perbaikan_eu{{$s}}" name="nilai_tl_perbaikan_eu{{$s}}"  value="{{number_format($ds->nilai_uki_eu, 2, ".", ",")}}">
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        -
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <input type="file" class="form-control form-control-sm" id="file_perbaikan{{$s}}" name="file_perbaikan{{$s}}" aria-label="Upload">
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <input type="text" class="form-control form-control-sm" id="catatan_perbaikan{{$s}}" name="catatan_perbaikan{{$s}}" value="{{$ds->description}}">
                                                                                                    </td> 
                                                                                                </tr>
                                                                                            @endforeach
                                                                                        
                                                                                        @endif                                                                                                
                                                                                    
                                                                                    @endif
                                                                                    
                                                                                </tbody>
                                                                            </table>
                                                                            <input type="hidden" name="jumlahRowPerbaikan" id="jumlahRowPerbaikan" value="{{$s}}">
                                                                            @endif
                                                                        </div>

                                                                        <div class="col-lg-3 col-3 mb-2 mb-lg-2">
                                                                            <label for="projectName" class="form-label">Tanggal Update SIPTL:</label>
                                                                            <input type="date" class="form-control" name="tanggal_update_siptl" id="tanggal_update_siptl" value="@if(!empty($edit)){{$edit->tanggal_update_siptl}}@endif" required>
                                                                        </div>
                                                                        

                                                                        <div class="col-lg-12 col-12 mb-12 mb-lg-2">
                                                                            <label for="projectName" class="form-label">Finalisasi Rencana Aksi:</label>
                                                                            <textarea class="form-control" rows="3" id="finalisasi_rencana_aksi" name="finalisasi_rencana_aksi" placeholder="Finalisasi Rencana Aksi (jika ada)">@if(!empty($edit)){{$edit->finalisasi_rencana_aksi}}@endif</textarea>
                                                                            <input type="hidden" name="uraian_kurdok" id="uraian_kurdok" value=""/>
                                                                        </div>

                                                                        <div class="col-lg-6 col-6 mb-2 mb-lg-2">
                                                                            <label for="projectName" class="form-label">Status UNOR:</label>
                                                                            <select class="form-select" id="id_status_unor" name="id_status_unor" onchange="setStatusUnor($(this))">
                                                                                @foreach($statusSIPTL as $itemS)
                                                                                <option value="{{$itemS->id}}" data-kode="{{$itemS->kode}}" @if(!empty($edit) && (int)$edit->id_status_unor === (int)$itemS->id) selected @endif>{{$itemS->kode}} - {{$itemS->nama}}</option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>

                                                                        <div class="col-lg-6 col-6 mb-2 mb-lg-2">
                                                                            <label for="projectName" class="form-label">Status SIPTL:</label>
                                                                            <select class="form-select" id="id_status_siptl" name="id_status_siptl" onchange="setStatus($(this))">
                                                                                @foreach($statusSIPTL as $itemS)
                                                                                <option value="{{$itemS->id}}" data-kode="{{$itemS->kode}}" @if(!empty($edit) && (int)$edit->id_status_siptl ===(int) $itemS->id) selected @endif>{{$itemS->kode}} - {{$itemS->nama}}</option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>

                                                                        <div class="col-lg-6 col-6 mb-2 mb-lg-2">
                                                                            <div class="row">
                                                                                <div class="col-lg-12 col-12 mb-0 mb-lg-0" id="div_catatan_unor">
                                                                                    <label for="projectName" class="form-label">Catatan UNOR:</label>
                                                                                    <textarea class="form-control" rows="3" id="catatan_unor" name="catatan_unor" placeholder="Catatan UNOR (alasan belum memadai)">@if(!empty($edit)){{$edit->catatan_unor}}@endif</textarea>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-lg-6 col-6 mb-2 mb-lg-2">
                                                                            <div class="row">
                                                                                <div class="col-lg-12 col-12 mb-2 mb-lg-2" id="div_catatan">
                                                                                    <label for="projectName" class="form-label">Catatan SIPTL:</label>
                                                                                    <textarea class="form-control" rows="3" id="catatan_siptl" name="catatan_siptl" placeholder="Catatan SIPTL (berdasarkan Status SIPTL)">@if(!empty($edit)){{$edit->catatan_siptl}}@endif</textarea>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>                                                                    
                                                                </div>
                                                            </div>
                                                        </div>
                                                    
                                                        <div class="button-items"> 
                                                            <button class="btn btn-primary btn-sm" type="button" onclick="submitForm();"><i class="fa fa-save"></i>&nbsp;Simpan Status SIPTL</button>
                                                            <button class="btn btn-secondary btn-sm" onclick="window.parent.$('#modal-iframe').iziModal('close');" type="button"><i class="fa fa-times-circle"></i>&nbsp;Batal</button>
                                                        </div>

                                                    </form>
                                                    
                                                </div>
                                            </div> 
                                        </div>                                           
                                        
                                    </div>
                                    
                                </div><!--end form-group-->
                            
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

function submitForm()
{
    ConfirmCallback("Apakah anda sudah yakin dengan isian anda?", 
        function(){
            $('#form-entry').submit();
        }, 
        function(){
            return false;
        }
    );
}

$(document).ready(function() {
	var errorClass;
    var errorElement;
	$("#form-entry").validate({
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


    tinymce.init({
        forced_root_block : "",
        selector: '#catatan_siptl',
        height: 200,
        content_style: 'body { Roboto,sans-serif; font-size:14px }',
        menubar: false,
        plugins: [
            'lists link charmap print preview' ,
            'code fullscreen',
            'media paste code wordcount'
        ],
        toolbar: 'bold italic | alignleft aligncenter ' +
            'alignright alignjustify | bullist numlist outdent indent',
    });
    
    tinymce.init({
        forced_root_block : "",
        selector: '#finalisasi_rencana_aksi',
        height: 200,
        content_style: 'body { Roboto,sans-serif; font-size:14px }',
        menubar: false,
        plugins: [
            'lists link charmap print preview' ,
            'code fullscreen',
            'media paste code wordcount'
        ],
        toolbar: 'bold italic | alignleft aligncenter ' +
            'alignright alignjustify | bullist numlist outdent indent',
    });

    tinymce.init({
        forced_root_block : "",
        selector: '#catatan_unor',
        height: 200,
        content_style: 'body { Roboto,sans-serif; font-size:14px }',
        menubar: false,
        plugins: [
            'lists link charmap print preview' ,
            'code fullscreen',
            'media paste code wordcount'
        ],
        toolbar: 'bold italic | alignleft aligncenter ' +
            'alignright alignjustify | bullist numlist outdent indent',
    });

    $('.file-upload').change(function(e) {
        if (e.target.files[0])
        {
            let number = $(this).data("number");
            let spanName = "span_file"+number;
            $("#"+spanName).html("<span style='color:green'>"+e.target.files[0].name+"</span>");
        }
    });

    @if(Session::has('notif')) 
        showNotif("{{ Session::get('notif')['type'] }}", "{{ Session::get('notif')['notification'] }}");
    @else
        setStatusUnor($("#id_status_unor"));
        setStatus($("#id_status_siptl"));
    @endif 
      
});


function setStatus(elm)
{
    let kode = elm.find(':selected').data("kode");
    if(kode === "BS" || kode === "BT" || kode === "TPTD")
    {   
        showNotif("warning", "Anda harus mengisi Catatan SIPTL (Alasan status SIPTL: "+kode+")");
        $("#div_catatan").show();        
    }
    else
    {
        $("#div_catatan").hide(); 
        $("#catatan_siptl").val("");
    }
}

function setStatusUnor(elm)
{
    let kode = elm.find(':selected').data("kode");
    if(kode === "BS" || kode === "BT" || kode === "TPTD")
    {   
        showNotif("warning", "Anda harus mengisi Catatan UNOR (Alasan status UNOR: "+kode+")");
        $("#div_catatan_unor").show();        
    }
    else
    {
        $("#div_catatan_unor").hide(); 
        $("#catatan_unor").val("");
    }
}

</script>

<!-- end page content -->

@endsection