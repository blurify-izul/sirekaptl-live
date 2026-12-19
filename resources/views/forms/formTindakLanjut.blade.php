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
                                                    @php
                                                    $disabled = "";
                                                    @endphp
                                                    @if(!empty($flowStatus))
                                                        @php
                                                        $disabled = $flowStatus->disabled;
                                                        @endphp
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
                                                                                            <th class="text-left">Nilai TL</th>
                                                                                            <th class="text-left">Nilai SS</th>
                                                                                            <th class="text-left">Nilai Sisa</th>
                                                                                        </tr>                                                                                    
                                                                                    </thead>
                                                                                    <tbody>
                                                                                        <tr>
                                                                                            <td>Rp. {{number_format($reach->nilai_rekomendasi_idr, 2, ".", ",")}}</td>
                                                                                            <td>Rp. {{number_format($reach->nilai_tl_idr, 2, ".", ",")}}</td>
                                                                                            <td>{{ isset($data->nilai_ss_idr) ? 'IDR ' . number_format($data->nilai_ss_idr, 2, ".", ",") : '—' }}</td>
                                                                                            <td>Rp. {{number_format($reach->nilai_rekomendasi_idr - $reach->nilai_tl_idr, 2, ".", ",")}}</td>
                                                                                        </tr>                                                                                    
                                                                                        <tr>
                                                                                            <td>$. {{number_format($reach->nilai_rekomendasi_usd, 2, ".", ",")}}</td>
                                                                                            <td>$. {{number_format($reach->nilai_tl_usd, 2, ".", ",")}}</td>
                                                                                            <td>{{ isset($data->nilai_ss_usd) ? 'USD ' . number_format($data->nilai_ss_usd, 2, ".", ",") : '—' }}</td>
                                                                                            <td>$. {{number_format($reach->nilai_rekomendasi_usd - $reach->nilai_tl_usd, 2, ".", ",")}}</td>
                                                                                        </tr>                                                                                     
                                                                                        <tr>
                                                                                            <td>&#8364;. {{number_format($reach->nilai_rekomendasi_eu, 2, ".", ",")}}</td>
                                                                                            <td>&#8364;. {{number_format($reach->nilai_tl_eu, 2, ".", ",")}}</td>
                                                                                            <td>{{ isset($data->nilai_ss_eu) ? 'EUR ' . number_format($data->nilai_ss_eu, 2, ".", ",") : '—' }}</td>
                                                                                            <td>&#8364;. {{number_format($reach->nilai_rekomendasi_eu - $reach->nilai_tl_eu, 2, ".", ",")}}</td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>KRW. {{number_format($reach->nilai_rekomendasi_krw, 2, ".", ",")}}</td>
                                                                                            <td>KRW. {{number_format($reach->nilai_tl_krw, 2, ".", ",")}}</td>
                                                                                            <td>{{ isset($data->nilai_ss_krw) ? 'KRW ' . number_format($data->nilai_ss_krw, 2, ".", ",") : '—' }}</td>
                                                                                            <td>KRW. {{number_format($reach->nilai_rekomendasi_krw - $reach->nilai_tl_krw, 2, ".", ",")}}</td>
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
                                                        <h5 class="card-title"> <i class="fas fa-pencil-alt font-14 text-blue"></i> Isian Tindak Lanjut Kerugian Negara: ({{$satker->kode}}) {{$satker->nama}}</h5>
                                                    </div>

                                                    <form action="{{url('/')}}/tl-save" method="POST" enctype="multipart/form-data" id="form-entry">
                                                        <input type="hidden" name="workflow_status" id="workflow_status" value="12">
                                                        <input type="hidden" name="id_rekom_satker" id="id_rekom_satker" value="{{$data->id}}">
                                                        <input type="hidden" name="id_rekomendasi" id="id_rekomendasi" value="{{$id}}">
                                                        <input type="hidden" name="id_satker" id="id_satker" value="{{$data->id_satker}}">
                                                        <input type="hidden" name="kode_satker" id="kode_satker" value="{{$data->satker->kode}}">
                                                        <input type="hidden" name="id_lhp" id="id_lhp" value="{{$idLHP}}">
                                                        <input type="hidden" name="nomor_lhp" id="nomor_lhp" value="{{$data->nomor_lhp}}">
                                                        <input type="hidden" name="no_reff_idt" id="no_reff_idt" value="{{$data->no_reff_idt}}">
                                                        <input type="hidden" name="setoran_bank" id="setoran_bank" value="{{$data->rekomendasi->is_setoran}}">
                                                        @csrf

                                                        <div id="loading_div" style="position: absolute; right: 40px;">        
                                                            <div class="d-flex align-items-center">
                                                                <strong>Loading...&nbsp;</strong>
                                                                <div class="spinner-border text-primary spinner-border-sm" role="status" aria-hidden="true"></div>
                                                            </div>                                                                                           
                                                        </div>

                                                        <div class="card-body">   
                                                             
                                                                 <div class="row">
                                                                       
                                                                        <div class="col-lg-12 col-12 mb-2 mb-lg-2">

                                                                            <div class="card">

                                                                                <div class="card-body">
                                                                                    <div class="table-responsive">
                                                                                        <table class="table table-bordered table-sm table-striped tableSetoran">
                                                                                            <thead class="thead-light">
                                                                                                <tr>
                                                                                                    <th>No.</th>
                                                                                                    <th>Skema TL *</th>
                                                                                                    <th>NTPN</th>
                                                                                                    <th>Nilai TL (Rp) *</th>
                                                                                                    <th>Nilai TL (USD)</th>
                                                                                                    <th>Nilai TL (EUR)</th>
                                                                                                    <th>Nilai TL (KRW)</th>
                                                                                                    <th>Bank Tujuan Setor</th>
                                                                                                    <th>Catatan (jika perlu)</th>
                                                                                                    <th></th>
                                                                                                </tr>
                                                                                            </thead>
                                                                                            <tbody>
                                                                                                @foreach($details->isEmpty() ? [null] : $details as $index => $ds)
                                                                                                    @php
                                                                                                        $s = $index + 1;
                                                                                                        $skema = $ds->skema_tl ?? $ds->jenis ?? 'setoran';
                                                                                                        $setor = $skema === 'setoran';
                                                                                                    @endphp
                                                                                                    <tr>
                                                                                                        <td class="nomor">{{ $s }}.</td>
                                                                                                        <td>
                                                                                                            <input type="hidden" name="setoran_id{{$s}}" value="{{ $ds->id ?? 0 }}">
                                                                                                            <select class="form-select form-select-sm skema-tl" style="min-width: 215px" name="skema_tl{{$s}}" aria-label="Skema TL" required {{$disabled}}>
                                                                                                                @foreach(\App\Entity\SetoranTindakLanjut::SKEMA_TL as $kode => $nama)
                                                                                                                    <option value="{{ $kode }}" @if($kode === $skema) selected @endif>{{ $nama }}</option>
                                                                                                                @endforeach
                                                                                                            </select>
                                                                                                        </td>
                                                                                                        <td>
                                                                                                            <input type="text" class="form-control form-control-sm ntpn" style="min-width: 125px" name="ntpn_setoran{{$s}}" maxlength="300" value="{{ $ds->ntpn ?? '' }}" @if($setor) required {{$disabled}} @else disabled @endif>
                                                                                                        </td>
                                                                                                        @foreach(['idr', 'usd', 'eu', 'krw'] as $currency)
                                                                                                            <td>
                                                                                                                <input type="text" class="form-control form-control-sm" style="min-width: 105px" inputmode="decimal" data-setoran="nominal"
                                                                                                                    name="nilai_tl_setoran_{{$currency}}{{$s}}" value="{{ $ds ? number_format($ds->{'nilai_tl_'.$currency} ?? 0, 2, '.', ',') : '' }}"
                                                                                                                    @if($currency === 'idr') required @endif {{$disabled}}>
                                                                                                            </td>
                                                                                                        @endforeach
                                                                                                        <td>
                                                                                                            <select class="form-select form-select-sm bank-setoran" style="min-width: 140px" name="id_bank_setoran{{$s}}" @if($setor) {{$disabled}} @else disabled @endif>
                                                                                                                <option value="">Pilih bank</option>
                                                                                                                @foreach($bank as $dt)
                                                                                                                    <option value="{{$dt->id}}" @if((string) ($ds->id_bank ?? '') === (string) $dt->id) selected @endif>{{$dt->nama}}</option>
                                                                                                                @endforeach
                                                                                                            </select>
                                                                                                        </td>
                                                                                                        <td><input class="form-control form-control-sm" style="min-width: 115px" name="catatan_setoran{{$s}}" value="{{ $ds->description ?? '' }}" {{$disabled}}></td>
                                                                                                        <td><button type="button" class="btn btn-sm bg-light hapus-tl" aria-label="Hapus baris" {{$disabled}}><i class="fa fa-trash"></i></button></td>
                                                                                                    </tr>
                                                                                                @endforeach
                                                                                            </tbody>
                                                                                        </table>
                                                                                    </div>
                                                                                    <small class="text-muted">NTPN wajib diisi hanya untuk skema Setor ke Kas Negara. Bank hanya dapat dipilih untuk skema tersebut.</small>
                                                                                    <input type="hidden" name="jumlahRowSetoran" id="jumlahRowSetoran" value="{{$s}}">
                                                                                    <div class="col-lg-12 text-end">
                                                                                        <button type="button" class="btn btn-blue btn-sm" onclick="addItemSetoran()" {{$disabled}}><i class="fa fa-plus"></i> Tambah Baris</button>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            
                                                                        </div>

                                                                        

                                                                    </div>

                                                            
                                                        
                                                        </div>
                                                        
                                                        <div class="button-items"> 
                                                            <button class="btn btn-primary btn-sm" type="button" onclick="submitForm();" {{$disabled}}><i class="fa fa-save"></i>&nbsp;Simpan</button>
                                                            <button class="btn btn-secondary btn-sm" onclick="window.parent.$('#modal-iframe').iziModal('close');" type="button"><i class="fa fa-times-circle"></i>&nbsp;Batal</button>
                                                        </div>
                                                    </form>
                                                    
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

function validSetoran(value)
{
    return !value || /^(?:\d+|\d{1,3}(?:\.\d{3})+)(?:,\d{1,2})?$/.test(value)
        || /^(?:\d+|\d{1,3}(?:,\d{3})+)(?:\.\d{1,2})?$/.test(value);
}

function submitForm()
{
    if (!document.getElementById('form-entry').reportValidity()) return;
    for (const field of document.querySelectorAll('#form-entry [data-setoran="nominal"]:enabled')) {
        if (!validSetoran(field.value.trim())) {
            field.focus();
            field.setCustomValidity('Gunakan format 125.000.000,50 atau 125,000,000.50');
            field.reportValidity();
            field.setCustomValidity('');
            return;
        }
    }
    ConfirmCallback("Apakah anda sudah yakin dengan isian anda?", 
        function(){
            $('#form-entry').submit();
        }, 
        function(){
            return false;
        }
    );
}



function syncSkema(row) {
    const scheme = row.querySelector('.skema-tl');
    const active = !scheme.disabled && scheme.value === 'setoran';
    const ntpn = row.querySelector('.ntpn');
    ntpn.required = active;
    ntpn.disabled = !active;
    row.querySelector('.bank-setoran').disabled = !active;
}

function numberDetails() {
    const rows = document.querySelectorAll('.tableSetoran tbody tr');
    rows.forEach((row, i) => {
        row.querySelector('.nomor').textContent = (i + 1) + '.';
        row.querySelectorAll('[name]').forEach(field => {
            field.name = field.name.replace(/\d+$/, String(i + 1));
        });
        syncSkema(row);
    });
    document.getElementById('jumlahRowSetoran').value = rows.length;
}

function addItemSetoran() {
    const body = document.querySelector('.tableSetoran tbody');
    const row = body.rows[0].cloneNode(true);
    row.querySelectorAll('input').forEach(field => {
        field.value = field.type === 'hidden' ? '0' : '';
    });
    row.querySelectorAll('select').forEach(field => field.selectedIndex = 0);
    body.appendChild(row);
    numberDetails();
    row.querySelector('.skema-tl').focus();
}

$('.tableSetoran').on('change', '.skema-tl', function () {
    syncSkema(this.closest('tr'));
}).on('click', '.hapus-tl', function () {
    const row = this.closest('tr');
    if (row.parentNode.rows.length <= 1) {
        showNotif('error', 'Minimal satu baris harus tersedia.');
        return;
    }
    bootbox.confirm('Hapus baris ini?', function (confirmed) {
        if (!confirmed) return;
        const id = row.querySelector('input[type=hidden]').value;
        function removeRow() {
            row.remove();
            numberDetails();
        }
        if (id === '0') return removeRow();
        $.get(site_url + '/delete-setoran/' + id)
            .done(result => Number(result) === 1 ? removeRow() : showNotif('error', 'Baris gagal dihapus.'))
            .fail(() => showNotif('error', 'Baris gagal dihapus.'));
    });
});

$(document).ready(function() {
	var errorClass;
    var errorElement;
	$("#form-entry").validate({
        errorClass: "help-inline",
        errorElement: "span",
        highlight:function(element, errorClass, validClass) {
            showNotif("warning", "Terdapat isian yang belum lengkap yang bertanda bintang");
        }
        /*
        ,
        unhighlight: function(element, errorClass, validClass) {
            $(element).parents('.control-group').removeClass('error');
            $(element).parents('.control-group').addClass('success');
        }
        */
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
    
   // new Selectr('#default');
    
});
</script>

<!-- end page content -->

@endsection