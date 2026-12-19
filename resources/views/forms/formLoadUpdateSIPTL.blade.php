<div class="form-group">
    <div class="row">
        <div class="card-header">
            <h6 class="card-title"> {{$data->kode_satker}} - {{$data->nama_satker}}</h5>
        </div>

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
                                <strong class="text-blue"><i class="fa fa-file"></i> Nomor LHP: {{$data->nomor_lhp}}</strong>
                                <br/>
                                {!!$data->description!!}
                            </p>
                        </div>
                        <div class="tab-pane fade" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">
                            <p class="mb-0">
                                <strong class="text-blue"><i class="fa fa-file-alt"></i> Nomor Temuan: {{$data->no_temuan}}</strong><br/>
                                {!!$data->temuan!!}
                            </p>
                        </div>
                        <div class="tab-pane fade active show" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
                            <p class="mb-0">
                                <strong class="text-blue"><i class="fa fa-thumbs-up"></i> No Reff IDT: {{$data->no_reff_idt}}</strong>, 
                                <strong class="text-blue">SIFAT: </strong>
                                <span class="badge badge-light bg-dark">
                                    @if($data->is_setoran === "ya")
                                        INFORMASI KERUGIAN NEGARA
                                    @else
                                        ADMINISTRASI
                                    @endif
                                </span>
                                <br/>
                                {!!$data->rekomendasi!!}
                                <br>
                                
                            </p>
                            @if($data->is_setoran === "ya")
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
            <h5 class="card-title"> <i class="fas fa-check font-14 text-blue"></i> Update Status SIPTL</h5>
        </div>
        

        <form action="{{url('/')}}/update-siptl-save" method="POST" enctype="multipart/form-data" id="form-entry">
            
            <input type="hidden" name="id_rekom_satker" id="id_rekom_satker" value="{{$data->id_rekom_satker}}">
            <input type="hidden" name="id_lhp" id="id_lhp" value="{{$data->id_lhp}}">
            <input type="hidden" name="no_reff_idt" id="no_reff_idt" value="{{$data->no_reff_idt}}">
            
            @csrf

            <div class="form-group">
                <div class="row">
                    <div class="col-lg-12 col-12 mb-2 mb-lg-0">
                        <div class="row">                                                                       
                            

                            <div class="col-lg-12 col-12 mb-2 mb-lg-2">
                                <label for="projectName" class="form-label">Nilai UNOR:</label>
                                
                                @if($data->is_setoran === "ya") 
                                    <table class="table table-bordered table-sm table-striped tableSetoran">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Nilai UNOR ( Rp )</th>
                                                <th>Nilai UNOR (<i class="ti ti-currency-dollar"></i>)</th>
                                                <th>Nilai UNOR (<i class="ti ti-currency-euro"></i>)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Rp. {{number_format($data->nilai_unor_idr, 2, ".", ",")}}</td>
                                                <td>Rp. {{number_format($data->nilai_unor_usd, 2, ".", ",")}}</td>
                                                <td>Rp. {{number_format($data->nilai_unor_eu, 2, ".", ",")}}</td>
                                            </tr>
                                        </tbody>
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Nilai SIPTL ( Rp ) *</th>
                                                <th>Nilai SIPTL (<i class="ti ti-currency-dollar"></i>)</th>
                                                <th>Nilai SIPTL (<i class="ti ti-currency-euro"></i>)</th>
                                            </tr>
                                        </thead>
                                            @php
                                                $nilaiSIPTLIDR = $data->nilai_unor_idr;
                                                if($data->nilai_tl_siptl_idr_final > 0)
                                                {
                                                    $nilaiSIPTLIDR = $data->nilai_tl_siptl_idr_final;                                                            
                                                }
                                                
                                                $nilaiSIPTLUSD = $data->nilai_unor_usd;
                                                if($data->nilai_tl_siptl_usd_final > 0)
                                                {
                                                    $nilaiSIPTLUSD = $data->nilai_tl_siptl_usd_final;                                                            
                                                }
                                                
                                                $nilaiSIPTLEU = $data->nilai_unor_eu;
                                                if($data->nilai_tl_siptl_eu_final > 0)
                                                {
                                                    $nilaiSIPTLEU = $data->nilai_tl_siptl_eu_final;                                                            
                                                }
                                            @endphp
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <input type="text" pattern="^\$\d{1,3}(,\d{3})*(\.\d+)?$" data-type="currency" class="form-control form-control-sm" value="{{number_format($nilaiSIPTLIDR,2,".",",")}}" name="nilai_tl_siptl_idr" id="nilai_tl_siptl_idr" required>
                                                </td>
                                                <td>
                                                    <input type="text" pattern="^\$\d{1,3}(,\d{3})*(\.\d+)?$" data-type="currency" class="form-control form-control-sm" value="{{number_format($nilaiSIPTLUSD,2,".",",")}}" name="nilai_tl_siptl_usd" id="nilai_tl_siptl_usd">
                                                </td>
                                                <td>
                                                    <input type="text" pattern="^\$\d{1,3}(,\d{3})*(\.\d+)?$" data-type="currency" class="form-control form-control-sm" value="{{number_format($nilaiSIPTLEU,2,".",",")}}" name="nilai_tl_siptl_eu" id="nilai_tl_siptl_eu">
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                @endif
                            </div>

                            <div class="col-lg-6 col-6 mb-2 mb-lg-2">
                                <label for="projectName" class="form-label">Tanggal Update SIPTL: *</label>
                                <input type="date" class="form-control" name="tanggal_update_siptl" id="tanggal_update_siptl" value="@if(!empty($edit)){{$edit->tanggal_update_siptl}}@endif" required>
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
                                <label for="projectName" class="form-label">Finalisasi Rencana Aksi:</label>
                                <textarea class="form-control" rows="3" id="finalisasi_rencana_aksi" name="finalisasi_rencana_aksi" placeholder="Finalisasi Rencana Aksi (jika ada)">@if(!empty($edit)){{$edit->finalisasi_rencana_aksi}}@endif</textarea>
                                <input type="hidden" name="uraian_kurdok" id="uraian_kurdok" value=""/>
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
            showNotif("warning", "Terdapat isian yang belum lengkap yang bertanda bintang");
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