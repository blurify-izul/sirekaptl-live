@extends('template.headerblank2')       
@section('content')    <!-- Page Content-->
<div class="page-content-tab page-content-popup">

    <div class="container-fluid">
       
        <div class="row">
            <div class="col-12 mt-2">
                <ul class="nav nav-tabs">
                    <li class="nav-item">
                        <a class="nav-link available" href="{{url('/level0-form')}}/{{$idLHP}}"><i class="ti ti-list"></i>&nbsp;List Temuan</a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link actives" href="#"><i class="ti ti-database"></i>&nbsp;List TL Rekomendasi</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link available" href="{{url('/tl-form')}}/{{$id}}/{{$data->id_satker}}"><i class="ti ti-pencil"></i>&nbsp;Form Update TL Rekomendasi</a>
                    </li>
                </ul>        
            </div><!--end col-->
        </div>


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
                                                        <h5 class="card-title"> <i class="fas fa-list-alt font-14 text-blue"></i> List TL Rekomendasi Satker: ({{$satker->kode}}) {{$satker->nama}}</h5>
                                                    </div>

                                                    <div class="col-lg-12 col-12 mt-2 mt-lg-2">
                                                        <div class="card">     
                                                            
                                                            <div class="card-header">
                                                                <button type="button" class="btn btn-primary btn-sm add-new"><i class="fa fa-plus"></i> TL Baru Untuk Rekomendasi Ini</button>
                                                            </div><!--end card-header-->

                                                            <div class="card-body"> 
                                                                
                                                                <table class="table table-sm table-bordered data-table">
                                                                    <thead class="thead-light">
                                                                        <tr>
                                                                            <th rowspan="2">No. Urut</th>
                                                                            <th rowspan="2">Tgl. TL</th>
                                                                            <th rowspan="2">Uraian TL</th>
                                                                            <th rowspan="2">Rencana Aksi</th>
                                                                            <th rowspan="2">Nilai TL</th>
                                                                            <th rowspan="2">Status</th>
                                                                            <th rowspan="2">Catatan</th>
                                                                            <th colspan="3" class="text-center">Permohonan</th>
                                                                            <th rowspan="2">#</th>
                                                                        </tr>
                                                                        <tr>
                                                                            
                                                                            <th>No. Surat</th>
                                                                            <th>Tanggal</th>
                                                                            <th>Uraian</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach($history as $item)
                                                                        <tr>
                                                                            <td class="align-baseline"><i class="ti ti-history"></i> {{$item->no_urut}}.</td>
                                                                            <td class="align-baseline">{{date_format(date_create($item->tanggal_tl), "d/m/Y")}}</td>
                                                                            <td class="align-baseline">                                                                                
                                                                                <strong>Judul</strong><br/>
                                                                                {{$item->judul_tl}}<br/>
                                                                                <strong>Uraian</strong><br/>
                                                                                {!!$item->uraian_tl!!}
                                                                            </td>
                                                                            <td class="align-baseline">{{$item->rencana_aksi}}</td>
                                                                            <td class="align-baseline">
                                                                                Rp.{{number_format($item->nilai_tl_idr, 2, ".", ",")}}<br/>
                                                                                $.{{number_format($item->nilai_tl_setoran_usd + $item->nilai_tl_dokumen_usd + $item->nilai_tl_perbaikan_usd, 2, ".", ",")}}<br/>
                                                                                &#8364;.{{number_format($item->nilai_tl_setoran_eu + $item->nilai_tl_dokumen_eu + $item->nilai_tl_perbaikan_eu, 2, ".", ",")}}
                                                                            </td>
                                                                            <td class="align-baseline">
                                                                                <strong>UKI:</strong><br>
                                                                                <span class="badge badge-info bg-blue">{{$item->status_uki}}</span><br/>
                                                                                <strong>ITJEN:</strong><br>
                                                                                <span class="badge badge-info bg-blue">{{$item->status_itjen}}</span><br/>
                                                                                <strong>UNOR:</strong><br>
                                                                                <span class="badge badge-info bg-blue">{{$item->status_unor->nama}}</span><br/>
                                                                                <strong>SIPTL:</strong><br>
                                                                                <span class="badge badge-info bg-blue">{{$item->status_siptl->nama}}</span>
                                                                            </td>
                                                                            <td class="align-baseline">
                                                                                <strong>UKI:</strong><br>
                                                                                {!! $item->catatan_uki !!}
                                                                                <br><strong>ITJEN:</strong><br>
                                                                                {!! $item->catatan_ITJEN !!}
                                                                            </td>                                                                            
                                                                            <td class="align-baseline">
                                                                                <strong>Validasi UKI:</strong><br>
                                                                                {{$item->no_surat_permohonan_uki}}<br>
                                                                                @if(!empty($item->file_permohonan_uki))
                                                                                <a href="{{ asset('assets') }}/upload_file/{{$item->file_permohonan_uki}}" target="_blank"><i class="ti ti-download"></i> File Surat</a><br>
                                                                                @endif
                                                                                <br><strong>Verifikasi ITJEN:</strong><br>
                                                                                {{$item->no_surat_permohonan_itjen}}<br>
                                                                                @if(!empty($item->file_permohonan_itjen))
                                                                                <a href="{{ asset('assets') }}/upload_file/{{$item->file_permohonan_itjen}}" target="_blank"><i class="ti ti-download"></i> File Surat</a><br>
                                                                                @endif
                                                                            </td>                                                                           
                                                                            <td class="align-baseline">
                                                                                <strong>Validasi UKI:</strong><br>
                                                                                @if(!empty($item->tanggal_permohonan_uki)){{date_format(date_create($item->tanggal_permohonan_uki), "d/m/Y")}}@endif<br>
                                                                                <br><strong>Verifikasi ITJEN:</strong><br>
                                                                                @if(!empty($item->tanggal_permohonan_itjen)){{date_format(date_create($item->tanggal_permohonan_itjen), "d/m/Y")}}@endif
                                                                            </td>                                                                             
                                                                            <td class="align-baseline">
                                                                                <strong>Validasi UKI:</strong><br>
                                                                                {{$item->uraian_permohonan_uki}}<br>
                                                                                <br><strong>Verifikasi ITJEN:</strong><br>
                                                                                {{$item->uraian_permohonan_itjen}}
                                                                            </td>
                                                                            <td class="align-baseline">
                                                                                <div class="float-end">                                   
                                                                                    <div class="dropdown d-inline-block"> 
                                                                                        <a class="dropdown-toggle" id="dLabel1" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                                                                                            <i class="las la-ellipsis-v font-24 text-muted"></i> 
                                                                                        </a>
                                                                                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dLabel1">
                                                                                            @if((int)$item->workflow_status === 0 || (int)$item->workflow_status === 3 || (int)$item->workflow_status === 6 || (int)$item->workflow_status === 7 || (int)$item->workflow_status === 8)
                                                                                                <a class="dropdown-item" href="{{url("/tl-form/$id/$idSatker/$item->id")}}"><i class="ti ti-pencil"></i> Edit</a>
                                                                                            @else
                                                                                                <a class="dropdown-item" href="{{url("/tl-form/$id/$idSatker/$item->id")}}"><i class="ti ti-search"></i> View Detail</a>
                                                                                            @endif
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </td>                                                                               
                                                                        </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>  <!--end card-body-->                                     
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                            </div> 
                                        </div>                                           
                                        
                                    </div>
                                    
                                </div><!--end form-group-->
                            </form>
                        </div>                        
                    </div><!--end card -body-->
                </div>
            </div> 

        </div> <!-- end row -->
    
    </div><!-- container -->

   
</div>
<script type="text/javascript" src="{{ asset('assets') }}/plugins/datatables/media/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="{{ asset('assets') }}/plugins/datatables/media/js/dataTables.buttons.min.js"></script> 
<script type="text/javascript" src="{{ asset('assets') }}/js/jszip.min.js"></script>
<script type="text/javascript" src="{{ asset('assets') }}/plugins/datatables/media/js/buttons.html5.min.js"></script>
<script type="text/javascript">

$(document).ready(function() {
	
    var table = $('.data-table').DataTable({
        dom: 'Blfrtip',
        buttons: [{
            extend: "excelHtml5",
            text: "<i class='fa fa-file-excel'></i>&nbsp;Excel",
        }],
        "order":[[0, "asc"]],
        "pageLength": 10,
        "aLengthMenu": [[10, 100, 200, -1], [10, 100, 200, "All"]]
    });
    
    $('.add-new').click(function(){
        window.location = site_url+"/tl-form/{{$id}}/{{$data->id_satker}}";
    });
    
});



</script>

<!-- end page content -->

@endsection