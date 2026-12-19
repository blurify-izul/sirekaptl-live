@extends('template.headerblank')       
@section('content')    <!-- Page Content-->
<div class="page-content-tab page-content-popup">

    <div class="container-fluid">
       
        <div class="row">
            <div class="col-12 mt-2">
                <ul class="nav nav-tabs">
                    <li class="nav-item">
                        <a class="nav-link available" href="{{url('/level0-form')}}/{{$idLHP}}"><i class="ti ti-list"></i>&nbsp;Daftar Temuan</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link available" href="{{url('/tl-form')}}/{{$id}}/{{$data->id_satker}}"><i class="ti ti-pencil"></i>&nbsp;Update TL</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link actives" href="#"><i class="ti ti-history"></i>&nbsp;Riwayat TL</a>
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
                                                        <h5 class="card-title"> <i class="fas fa-history font-14 text-blue"></i> Riwayat TL Satker</h5>
                                                    </div>
                                                    <div class="col-lg-12 col-12 mt-2 mt-lg-2">
                                                        <div class="card">     
                                                            
                                                            <div class="card-header">
                                                                <button type="button" class="btn btn-primary btn-sm add-new"><i class="ti ti-plus"></i> TL Baru Untuk Rekomendasi Ini</button>
                                                            </div><!--end card-header-->

                                                            <div class="card-body"> 
                                                                
                                                                <table class="table table-sm table-bordered">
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
                                                                                $.{{number_format($item->nilai_tl_usd, 2, ".", ",")}}<br/>
                                                                                &#8364;.{{number_format($item->nilai_tl_eu, 2, ".", ",")}}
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

    $("#loading_div").hide();
    
});



function getNIP(event, num)
{
    
    let keyInsert = event.which || event.keyCode;
    
    if(keyInsert === 13)
    {
       
        //198609052009121001
        $("#loading_div").show();
        if($("#nip"+num).val().length >= 18)
        {
            var output = true;
            
            $.ajax({    
                url: "https://sibangkoman.pu.go.id/pendaftaran-online/form-daftar/form/cekNip",
                dataType: "json",
                type: "GET",
                timeout: 5000,                
                async: true,
                cache: false,
                data: { 
                    nip: $("#nip"+num).val() 
                }
            })
            .done(function(dt, textStatus, jqXHR)
            {
                console.log(dt);
                $("#nama_lengkap"+num).val(dt[0].resource[0].nama);
                $("#loading_div").hide();
            })
            .fail(function (jqXHR, textStatus, errorThrown) {
                $("#loading_div").hide();
                $("#nip"+num).val("");
                showNotif("error", "NIP Tidak ditemukan!");
            }); 
        }
        else{
            showNotif("error", "Jumlah karakter NIP tidak boleh kurang dari 18");
        }
    }    
    
}

function removeThis(num)
{
    var LastNum = parseFloat($("#last_id").val()); 
    if(LastNum > 1)
    {
        bootbox.confirm({
            title: "Attention please!",
            message: "<div><i class='ti ti-alert-triangle' style='font-size:20px; color:#005ba3'></i> <span style='position: absolute;top: 16px; left: 43px;'>apakah anda yakin ingin menghapus baris ini?</span><div>",
            buttons: {
                cancel: {
                    label: '<i class="icon-off"></i> Cancel',
                    className: 'btn-mini'
                },
                confirm: {
                    label: '<i class="icon-check"></i> Confirm',
                    className: 'btn-mini btn-inverse'
                }
            },
            callback: function (result) {
                if(result) {
                    $("#rowCopy"+num).closest('tr').remove();
                    var newNum = LastNum - 1;
                    $("#last_id").val(newNum);
                    
                    if(num < LastNum) {
                        var next = num;
                        var to = num-1;

                        for(var i = num; i < LastNum; i++){
                            next++;
                            to++;

                            $("#rowCopy"+next).attr("id","rowCopy"+to);
                            $("#rowCopy"+to).find("#no_urut"+next).attr("id","no_urut"+to).html(to+".&nbsp;");
                            $("#rowCopy"+to).find("#id_pic"+next).attr("id","id_pic"+to);
                            $("#rowCopy"+to).find("#nip"+next).attr("id","nip"+to).attr("name","nip"+to).attr("onkeydown","getNIP(event, "+to+")"); 
                            $("#rowCopy"+to).find("#nama_lengkap"+next).attr("id","nama_lengkap"+to);
                            $("#rowCopy"+to).find("#id_jabatan"+next).attr("id","id_jabatan"+to);
                            $("#rowCopy"+to).find("#delete_row"+next).attr("id","delete_row"+to).attr("name","delete_row"+to).attr("onclick","removeThis("+to+")");
            
                        }
                        
                    }	
                }
            }
        });
    }
    else{
        showNotif("error", "Anda tidak bisa mengapus semua baris, minimal 1 baris harus tersedia");
    }
}

function addItem()
{
    var count = parseFloat($("#last_id").val());
    
    var next = count + 1
    var clone = $("#rowCopy"+count).clone(true, true).attr('id', 'rowCopy'+next).appendTo(".bodyClone");
    
    clone.find("#rowCopy"+count).attr("id","rowCopy"+next);
    
    clone.find("#no_urut"+count).attr("id","no_urut"+next);
    $("#no_urut"+next).html(next+".&nbsp;"); 

    clone.find("#id_pic"+count).attr("id","id_pic"+next).attr("name","id_pic"+next);                 
    $("#id_pic"+next).val("");

    clone.find("#nip"+count).attr("id","nip"+next).attr("name","nip"+next).attr("onkeydown","getNIP(event, "+next+")");                 
    $("#nip"+next).val("");
    
    clone.find("#nama_lengkap"+count).attr("id","nama_lengkap"+next).attr("name","nama_lengkap"+next);                 
    $("#nama_lengkap"+next).val("");    
    
    clone.find("#id_jabatan"+count).attr("id","id_jabatan"+next).attr("name","id_jabatan"+next);  
    
    clone.find("#delete_row"+count).attr("id","delete_row"+next).attr("name","delete_row"+next).attr("onclick","removeThis("+next+")");       
    
    $("#nip"+next).focus();
    $("#last_id").val(next);
    count++;    
    
}


</script>

<!-- end page content -->

@endsection