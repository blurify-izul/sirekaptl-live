@extends('template.headerblank')       
@section('content')    <!-- Page Content-->
<div class="page-content-tab page-content-popup">

    <div class="container-fluid">
       

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h6 class="page-title text-small">Approval Tindak Lanjut</h6>
                    </div><!--end card-header-->
                    <div class="card-body">

                        <div class="col-lg-12"> 
                            <div class="accordion accordion-flush" id="accordionFlushExample">
                                <div class="accordion-item">
                                    <h5 class="accordion-header m-0" id="flush-headingOne">
                                        <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                                            <i class="ti ti-list-check"></i> Permohonan
                                        </button>
                                    </h5>
                                    <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample" style="">
                                        <div class="accordion-body">
                                            <div class="row">
                                                <table class="table table-bordered table-sm">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Satker</th>
                                                            <th>Unit Organisasi</th>
                                                            <th>Lokasi</th>
                                                            <th>Satker Lama</th>
                                                            <th>Balai</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>{{$permohonan->satker->kode}} - {{$permohonan->satker->nama}}</td>
                                                            <td>{{$permohonan->satker->unor->nama}}</td>
                                                            <td>{{$permohonan->satker->lokasi->nama}}</td>
                                                            <td>{{$permohonan->satker_lama}}</td>
                                                            <td>{{$permohonan->balai}}</td>
                                                        </tr>
                                                    </tbody>
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Tahun LHP/IPS</th>
                                                            <th>Tgl. Permohonan & Submit</th>
                                                            <th>No. LHP</th>
                                                            <th>No. Reff LHP</th>
                                                            <th>No. Reff IDT</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>{{$permohonan->tahun_lhp_ips}} / {{$permohonan->tahun_lhp}}</td>
                                                            <td>{{date_format(date_create($permohonan->tanggal_permohonan), "d/m/Y")}} & {{date_format(date_create($edit->tanggal_submit), "d/m/Y")}}</td>
                                                            <td>{{$permohonan->nomor_lhp}}</td>
                                                            <td>{{$permohonan->no_reff_lhp}}</td>
                                                            <td>{{$permohonan->no_reff_idt}}</td>
                                                        </tr>
                                                    </tbody>

                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Jenis LHP</th>
                                                            <th>Jenis Temuan</th>
                                                            <th colspan="3"></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>{{$permohonan->jenis_lhp->kode}} ({{$permohonan->jenis_lhp->nama}})</td>
                                                            <td>{{$permohonan->jenis_temuan->kode}} ({{$permohonan->jenis_temuan->nama}})</td>
                                                            <td>&nbsp;</td>
                                                        </tr>
                                                    </tbody>

                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Nilai Rekomendasi (Rp)</th>
                                                            <th>Nilai Rekomendasi (<i class="ti ti-currency-dollar"></i>)</th>
                                                            <th>Nilai Rekomendasi (<i class="ti ti-currency-euro"></i>)</th>
                                                            <th colspan="2"></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>{{number_format($permohonan->nilai_rekomendasi_idr, 2, ".", ",")}}</td>
                                                            <td>{{number_format($permohonan->nilai_rekomendasi_usd, 2, ".", ",")}}</td>
                                                            <td>{{number_format($permohonan->nilai_rekomendasi_eu, 2, ".", ",")}}</td>
                                                            <td>&nbsp;</td>
                                                        </tr>
                                                    </tbody>
                                                    
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Judul Matriks</th>
                                                            <th>Judul Temuan Besar</th>
                                                            <th>Rekomendasi Temuan Besar</th>
                                                            <th colspan="2"></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>{!! $permohonan->judul_matriks !!}</td>
                                                            <td>{!! $permohonan->judul_temuan_besar !!}</td>
                                                            <td>{!! $permohonan->rekomendasi_temuan_besar !!}</td>
                                                            <td>&nbsp;</td>
                                                        </tr>
                                                    </tbody>

                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th colspan="5">Underlying Document</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td colspan="5">
                                                                <table class="table table-bordered table-striped table-sm">
                                                                    <thead>
                                                                        <tr class="thead-light">
                                                                            <th>Get File</th>
                                                                            <th>Keterangan / Nama File</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @if(!empty($permohonan->file1))
                                                                        <tr>
                                                                            <td style="width: 500px">
                                                                                <a href="{{ asset('assets') }}/upload_file/{{$permohonan->file1}}" target="_blank">
                                                                                    <label  style="cursor: pointer" for="file1" id="label_file1"><i class="ti ti-download"></i>
                                                                                        <span class="font-12" id="span_file1">
                                                                                            <span style="color: green">{{$permohonan->file1}}</span>
                                                                                        </span>
                                                                                    </label>
                                                                                </a>
                                                                            </td>
                                                                            <td>
                                                                                {{$permohonan->info_file1}}
                                                                            </td>
                                                                        </tr>
                                                                        @endif

                                                                        @if(!empty($permohonan->file2))
                                                                        <tr>
                                                                            <td style="width: 500px">
                                                                                <a href="{{ asset('assets') }}/upload_file/{{$permohonan->file2}}" target="_blank">
                                                                                    <label  style="cursor: pointer" for="file2" id="label_file2"><i class="ti ti-download"></i>
                                                                                        <span class="font-12" id="span_file2">
                                                                                            <span style="color: green">{{$permohonan->file2}}</span>
                                                                                        </span>
                                                                                    </label>
                                                                                </a>
                                                                            </td>
                                                                            <td>
                                                                                {{$permohonan->info_file2}}
                                                                            </td>
                                                                        </tr>
                                                                        @endif

                                                                        @if(!empty($permohonan->file3))
                                                                        <tr>
                                                                            <td style="width: 500px">
                                                                                <a href="{{ asset('assets') }}/upload_file/{{$permohonan->file3}}" target="_blank">
                                                                                    <label  style="cursor: pointer" for="file3" id="label_file3"><i class="ti ti-download"></i>
                                                                                        <span class="font-12" id="span_file3">
                                                                                            <span style="color: green">{{$permohonan->file3}}</span>
                                                                                        </span>
                                                                                    </label>
                                                                                </a>
                                                                            </td>
                                                                            <td>
                                                                                {{$permohonan->info_file3}}
                                                                            </td>
                                                                        </tr>
                                                                        @endif

                                                                        @if(!empty($permohonan->file4))
                                                                        <tr>
                                                                            <td style="width: 500px">
                                                                                <a href="{{ asset('assets') }}/upload_file/{{$permohonan->file4}}" target="_blank">
                                                                                    <label  style="cursor: pointer" for="file4" id="label_file4"><i class="ti ti-download"></i>
                                                                                        <span class="font-12" id="span_file4">
                                                                                            <span style="color: green">{{$permohonan->file4}}</span>
                                                                                        </span>
                                                                                    </label>
                                                                                </a>
                                                                            </td>
                                                                            <td>
                                                                                {{$permohonan->info_file4}}
                                                                            </td>
                                                                        </tr>
                                                                        @endif

                                                                        @if(!empty($permohonan->file5))
                                                                        <tr>
                                                                            <td style="width: 500px">
                                                                                <a href="{{ asset('assets') }}/upload_file/{{$permohonan->file5}}" target="_blank">
                                                                                    <label  style="cursor: pointer" for="file5" id="label_file5"><i class="ti ti-download"></i>
                                                                                        <span class="font-12" id="span_file5">
                                                                                            <span style="color: green">{{$permohonan->file5}}</span>
                                                                                        </span>
                                                                                    </label>
                                                                                </a>
                                                                            </td>
                                                                            <td>
                                                                                {{$permohonan->info_file5}}
                                                                            </td>
                                                                        </tr>
                                                                        @endif

                                                                    </tbody>
                                                                </table>
                                                            </td>
                                                            
                                                        </tr>
                                                    </tbody>

                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Target Penyelesaian</th>
                                                            <th colspan="4">&nbsp;</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>{{date_format(date_create($permohonan->target_selesai), "d/m/Y")}}</td>
                                                            <td>&nbsp;</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="accordion-item">
                                    <h5 class="accordion-header m-0" id="flush-headingTwo">
                                        <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="true" aria-controls="flush-collapseTwo">
                                            <i class="ti ti-list-check"></i> Approval
                                        </button>
                                    </h5>
                                    <div id="flush-collapseTwo" class="accordion-collapse collapse show" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample" style="">
                                        <div class="accordion-body">
                                            <div class="row">
                                                <form action="{{url('/')}}/approval-save" method="POST" enctype="multipart/form-data" id="form-entry">
                                                    <input type="hidden" name="id" id="id" value="@if(!empty($edit)){{$edit->id}}@endif">
                                                    <input type="hidden" name="id_ptl_1" id="id_ptl_1" value="@if(!empty($edit)){{$edit->id_ptl_1}}@endif">
                                                    @csrf
                                                    <div class="form-group">
                                                        <div class="row">
                                                            <div class="col-lg-12 col-12 mb-2 mb-lg-0">
                                                                <div class="form-group">
                                                                    <div class="row">
                                                                        <div class="col-lg-4 col-4 mb-2 mt-2 mb-lg-0">
                                                                            <label class="form-label">Nilai SS (IDR):</label>
                                                                            <div class="input-group mb-2">
                                                                                <span class="input-group-text">Rp</span>
                                                                                <input type="text" pattern="^\$\d{1,3}(,\d{3})*(\.\d+)?$" data-type="currency" class="form-control" value="@if(!empty($edit)){{number_format($edit->nilai_ss_idr,2,".",",")}}@endif" name="nilai_ss_idr" id="nilai_ss_idr">
                                                                            </div>
                                                                        </div>  
                    
                                                                        <div class="col-lg-4 col-4 mb-2 mt-2 mb-lg-0">
                                                                            <label class="form-label">Nilai SS (USD):</label>
                                                                            <div class="input-group mb-2">
                                                                                <span class="input-group-text"><i class="ti ti-currency-dollar"></i></span>
                                                                                <input type="text" pattern="^\$\d{1,3}(,\d{3})*(\.\d+)?$" data-type="currency" class="form-control" value="@if(!empty($edit)){{number_format($edit->nilai_ss_usd,2,".",",")}}@endif" name="nilai_ss_usd" id="nilai_ss_usd">
                                                                            </div>
                                                                        </div> 
                    
                                                                        <div class="col-lg-4 col-4 mb-2 mt-2 mb-lg-0">
                                                                            <label class="form-label">Nilai SS (EU):</label>
                                                                            <div class="input-group mb-2">
                                                                                <span class="input-group-text"><i class="ti ti-currency-euro"></i></span>
                                                                                <input type="text" pattern="^\$\d{1,3}(,\d{3})*(\.\d+)?$" data-type="currency" class="form-control" value="@if(!empty($edit)){{number_format($edit->nilai_ss_eu,2,".",",")}}@endif" name="nilai_ss_eu" id="nilai_ss_eu">
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-lg-4 col-4 mb-2 mt-2 mb-lg-0">
                                                                            <label class="form-label">Nilai TPTD (IDR):</label>
                                                                            <div class="input-group mb-2">
                                                                                <span class="input-group-text">Rp</span>
                                                                                <input type="text" pattern="^\$\d{1,3}(,\d{3})*(\.\d+)?$" data-type="currency" class="form-control" value="@if(!empty($edit)){{number_format($edit->nilai_tptd_idr,2,".",",")}}@endif" name="nilai_tptd_idr" id="nilai_tptd_idr">
                                                                            </div>
                                                                        </div>  
                    
                                                                        <div class="col-lg-4 col-4 mb-2 mt-2 mb-lg-0">
                                                                            <label class="form-label">Nilai TPTD (USD):</label>
                                                                            <div class="input-group mb-2">
                                                                                <span class="input-group-text"><i class="ti ti-currency-dollar"></i></span>
                                                                                <input type="text" pattern="^\$\d{1,3}(,\d{3})*(\.\d+)?$" data-type="currency" class="form-control" value="@if(!empty($edit)){{number_format($edit->nilai_tptd_usd,2,".",",")}}@endif" name="nilai_tptd_usd" id="nilai_tptd_usd">
                                                                            </div>
                                                                        </div> 
                    
                                                                        <div class="col-lg-4 col-4 mb-2 mt-2 mb-lg-0">
                                                                            <label class="form-label">Nilai TPTD (EU):</label>
                                                                            <div class="input-group mb-2">
                                                                                <span class="input-group-text"><i class="ti ti-currency-euro"></i></span>
                                                                                <input type="text" pattern="^\$\d{1,3}(,\d{3})*(\.\d+)?$" data-type="currency" class="form-control" value="@if(!empty($edit)){{number_format($edit->nilai_tptd_eu,2,".",",")}}@endif" name="nilai_tptd_eu" id="nilai_tptd_eu">
                                                                            </div>
                                                                        </div>
                                                                        

                                                                        <div class="col-lg-4 col-4 mb-2 mt-2 mb-lg-0">
                                                                            <label class="form-label">Nilai Sisa (IDR):</label>
                                                                            <div class="input-group mb-2">
                                                                                <span class="input-group-text">Rp</span>
                                                                                <input type="text" pattern="^\$\d{1,3}(,\d{3})*(\.\d+)?$" data-type="currency" class="form-control" value="@if(!empty($edit)){{number_format($edit->nilai_sisa_idr,2,".",",")}}@endif" name="nilai_sisa_idr" id="nilai_sisa_idr">
                                                                            </div>
                                                                        </div>  
                    
                                                                        <div class="col-lg-4 col-4 mb-2 mt-2 mb-lg-0">
                                                                            <label class="form-label">Nilai Sisa (USD):</label>
                                                                            <div class="input-group mb-2">
                                                                                <span class="input-group-text"><i class="ti ti-currency-dollar"></i></span>
                                                                                <input type="text" pattern="^\$\d{1,3}(,\d{3})*(\.\d+)?$" data-type="currency" class="form-control" value="@if(!empty($edit)){{number_format($edit->nilai_sisa_usd,2,".",",")}}@endif" name="nilai_sisa_usd" id="nilai_sisa_usd">
                                                                            </div>
                                                                        </div> 
                    
                                                                        <div class="col-lg-4 col-4 mb-2 mt-2 mb-lg-0">
                                                                            <label class="form-label">Nilai Sisa (EU):</label>
                                                                            <div class="input-group mb-2">
                                                                                <span class="input-group-text"><i class="ti ti-currency-euro"></i></span>
                                                                                <input type="text" pattern="^\$\d{1,3}(,\d{3})*(\.\d+)?$" data-type="currency" class="form-control" value="@if(!empty($edit)){{number_format($edit->nilai_sisa_eu,2,".",",")}}@endif" name="nilai_sisa_eu" id="nilai_sisa_eu">
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-lg-4 col-4 mb-2 mt-2 mb-lg-0">
                                                                            <label for="projectName" class="form-label">Uraian TL BPK:</label>
                                                                            <textarea class="form-control" rows="3" id="uraian_tl_bpk" name="uraian_tl_bpk">@if(!empty($edit)){{$edit->uraian_tl_bpk}}@endif</textarea>
                                                                        </div>
                    
                                                                        <div class="col-lg-4 col-4 mb-2 mt-2 mb-lg-0">
                                                                            <label for="projectName" class="form-label">Kekurangan TL BPK:</label>
                                                                            <textarea class="form-control" rows="3" id="kekurangan_tl_bpk" name="kekurangan_tl_bpk">@if(!empty($edit)){{$edit->kekurangan_tl_bpk}}@endif</textarea>
                                                                        </div>
                    
                                                                        <div class="col-lg-4 col-4 mb-2 mt-2 mb-lg-0">
                                                                            <label for="projectName" class="form-label">Uraian Kekurangan Dokumen:</label>
                                                                            <textarea class="form-control" rows="3" id="uraian_kurdok" name="uraian_kurdok">@if(!empty($edit)){{$edit->uraian_kurdok}}@endif</textarea>
                                                                        </div>
                                                                        
                                                                        <div class="col-lg-3 col-3 mb-2 mt-2 mb-lg-0">
                                                                            <label class="form-label">Tgl. Approval:*</label>
                                                                            <input type="date" class="form-control" value="@if(!empty($edit)){{date_format(date_create($edit->tanggal_approval),"Y-m-d")}}@endif" name="tanggal_approval" id="tanggal_approval" required>
                                                                        </div>
                                                                        
                    
                                                                        <div class="col-lg-3 col-3 mb-2 mt-2 mb-lg-0">
                                                                            <label for="projectName" class="form-label">Status Approval - UNOR:</label>
                                                                            <select class="form-select" id="id_status" name="id_status">
                                                                                @foreach($statusTL as $item)
                                                                                <option value="{{$item->id}}" @if(!empty($edit) && $edit->id_status === $item->id) selected @endif>{{$item->kode}} - {{$item->nama}}</option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>
                    
                                                                        <div class="col-lg-3 col-3 mb-2 mt-2 mb-lg-0">
                                                                            <label for="projectName" class="form-label">Status Upload SIPTL:</label>
                                                                            <select class="form-select" id="status_upload_siptl" name="status_upload_siptl">
                                                                               <option value="Sudah">Sudah Lengkap</option>
                                                                               <option value="Belum">Belum Lengkap</option>
                                                                            </select>
                                                                        </div>
                    
                                                                        <div class="col-lg-3 col-3 mb-2 mt-2 mb-lg-0">
                                                                            <label for="projectName" class="form-label">Simpan Sebagai:</label>
                                                                            <select class="form-select" id="workflow_status" name="workflow_status">
                                                                                <option value="0">Draft (masih bisa di edit)</option>
                                                                                <option value="1">Final (lanjut validasi)</option>
                                                                            </select>
                                                                        </div>
                    
                                                                        
                                                                    </div>
                                                                </div> 
                                                                
                                                                <div class="button-items"> 
                                                                    <button class="btn btn-primary btn-sm" type="submit"><i class="fa fa-save"></i>&nbsp;Simpan</button>
                                                                    <button class="btn btn-dark btn-sm" type="button" onclick="returnForm({{$edit->id}})"><i class="fa fa-arrow-circle-left"></i>&nbsp;Kembalikan</button>
                                                                    <button class="btn btn-secondary btn-sm" onclick="window.parent.$('#modal-iframe').iziModal('close');" type="button"><i class="fa fa-times-circle"></i>&nbsp;Batal</button>
                                                                </div>
                                                            </div>                                           
                                                            
                                                        </div>
                                                        
                                                    </div><!--end form-group-->
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>    
                            </div>
                            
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
        selector: '#uraian_tl_bpk',
        height: 150,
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
        selector: '#kekurangan_tl_bpk',
        height: 150,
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
        selector: '#uraian_kurdok',
        height: 150,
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

    
});

function returnForm(id)
{
    popUp(site_url+"/approval-return/"+id, "600px", "350px");
}

function browseSatker()
{
    popUp(site_url+"/browse-satker");
}

function closeMe()
{
    window.parent.$('#modal-iframe').iziModal('close');
    if(window.parent.$('.data-table').length > 0 ) {
        window.parent.$('.data-table').DataTable().ajax.reload();
    } 
}

</script>

<!-- end page content -->

@endsection