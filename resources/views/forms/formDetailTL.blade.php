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

                                                    @if(!empty($flowStatus))
                                                        <div class="row">
                                                            <div class="col-lg-12">
                                                                <div class="alert {{$flowStatus->cssClass}} border-0" role="alert">
                                                                    <strong><i class="fas fa-exclamation-triangle"></i> Status: </strong> {{$flowStatus->infoTL}}                    
                                                                    @if(!empty($flowStatus->catatan))
                                                                        <p class="mt-2 mt-lg-2 mb-0 mb-lg-0">
                                                                            {!!$flowStatus->catatan!!}
                                                                        </p>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif

                                                    <div class="card-header">
                                                        <h5 class="card-title"> <i class="fas fa-bell font-14 text-blue"></i>  Informasi LHP & Temuan</h5>
                                                    </div>
                                                    
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-sm-3">
                                                                <div class="nav flex-column nav-pills text-left" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                                                    <a class="nav-link waves-effect waves-light active" id="v-pills-home-tab" data-bs-toggle="pill" href="#v-pills-home" role="tab" aria-controls="v-pills-home" aria-selected="true">Info LHP</a>
                                                                    <a class="nav-link waves-effect waves-light" id="v-pills-profile-tab" data-bs-toggle="pill" href="#v-pills-profile" role="tab" aria-controls="v-pills-profile" aria-selected="false">Info Temuan</a>
                                                                    <a class="nav-link waves-effect waves-light" id="v-pills-settings-tab" data-bs-toggle="pill" href="#v-pills-settings" role="tab" aria-controls="v-pills-settings" aria-selected="false">Info Rekomendasi</a>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-9">
                                                                <div class="tab-content mo-mt-2" id="v-pills-tabContent">
                                                                    <div class="tab-pane fade active show" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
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
                                                                    <div class="tab-pane fade" id="v-pills-settings" role="tabpanel" aria-labelledby="v-pills-settings-tab">
                                                                        <p class="mb-0">
                                                                            <strong class="text-blue"><i class="fa fa-thumbs-up"></i> No Reff IDT: {{$data->rekomendasi->no_reff_idt}}</strong><br/>
                                                                            {!!$data->rekomendasi->rekomendasi!!}
                                                                        </p>
                                                                        <p class="mt-2">
                                                                            <h6 class="text-blue">Nilai Rekomendasi:</h6>
                                                                            <span class="badge badge-info bg-info font-14">Rp. {{number_format($data->rekomendasi->rekomendasi_nilai_idr, 2, ".", ",")}}</span>
                                                                            <span class="badge badge-info bg-info font-14">$. {{number_format($data->rekomendasi->rekomendasi_nilai_usd, 2, ".", ",")}}</span>
                                                                            <span class="badge badge-info bg-info font-14">€. {{number_format($data->rekomendasi->rekomendasi_nilai_eu, 2, ".", ",")}}</span>
                                                                        </p>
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
                                                            <li class="nav-item">
                                                                <a class="nav-link" data-bs-toggle="tab" href="#settings" role="tab" aria-selected="false"><i class="fa fa-upload"></i> Bukti Setoran</a>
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

                                                            <div class="tab-pane p-3" id="settings" role="tabpanel">
                                                                <div class="row">
                                                                    <div class="col-lg-12 col-12 mb-0 mb-lg-0">
                                                                        <table class="table table-sm table-bordered  mb-0 mb-lg-0">
                                                                            <thead class="thead-light">
                                                                                <tr>
                                                                                    <th colspan="3">Nilai Rekomendasi</th>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Rp. {{number_format($data->rekomendasi->rekomendasi_nilai_idr, 2, ".", ",")}}</td>
                                                                                    <td><i class="ti ti-currency-dollar"></i> {{number_format($data->rekomendasi->rekomendasi_nilai_usd, 2, ".", ",")}}</td>
                                                                                    <td><i class="ti ti-currency-euro"></i> {{number_format($data->rekomendasi->rekomendasi_nilai_eu, 2, ".", ",")}}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th colspan="3">Nilai TL</th>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Rp. {{number_format($edit->nilai_tl_idr, 2, ".", ",")}}</td>
                                                                                    <td><i class="ti ti-currency-dollar"></i> {{number_format($edit->nilai_tl_usd, 2, ".", ",")}}</td>
                                                                                    <td><i class="ti ti-currency-euro"></i> {{number_format($edit->nilai_tl_usd, 2, ".", ",")}}</td>
                                                                                </tr>                                                                                
                                                                                <tr>
                                                                                    <th colspan="2">NPTN</th>
                                                                                    <th> File Bukti Setor</th>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td colspan="2">@if(!empty($edit)){{$edit->nptn}}@endif</td>
                                                                                    <td>@if(!empty($edit->file_bukti_setor))<a href="{{ asset('assets') }}/upload_file/{{$edit->file_bukti_setor}}" target="_blank">{{$edit->file_bukti_setor}}</a>@endif</td>
                                                                                </tr>
                                                                            </thead>
                                                                        </table>
                                                                    </div>
                                                                </div>

                                                            </div>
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
<script src="{{ asset('assets') }}/js/jquery.validate.min.js"></script>
<script src="{{ asset('assets') }}/plugins/tinymce/tinymce.min.js"></script>
<script type="text/javascript">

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
        selector: '#uraian_tl',
        height: 200,
        content_style: 'body { Roboto,sans-serif; font-size:14px }',
        menubar: false,
        readonly : 1,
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
        selector: '#rencana_aksi',
        height: 200,
        content_style: 'body { Roboto,sans-serif; font-size:14px }',
        menubar: false,
        readonly : 1,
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
        selector: '#catatan_uki',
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

    $("#div_catatan").hide();    
});


function setStatus(elm)
{
    if(elm.val() === "memadai")
    {
        $("#div_catatan").hide();
        $("#catatan_uki").val(""); 
    }
    else
    {
        $("#div_catatan").show(); 
        showNotif("warning", "Anda harus mengisi Catatan UKI (Alasan Belum Memadai)");
    }
}

</script>

<!-- end page content -->

@endsection