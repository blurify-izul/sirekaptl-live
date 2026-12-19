@extends('template.header')       
@section('content')    <!-- Page Content-->
<link href="{{ asset('assets') }}/plugins/select/selectr.min.css" rel="stylesheet" type="text/css" />
<style>
.selectr-tag {
    background: #5897fb;
}
</style>
<div class="row">
    <div class="col-sm-12">
        <div class="page-title-box">
            <div class="float-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">SIREKAPTL</a></li><!--end nav-item-->
                    <li class="breadcrumb-item"><a href="#">Laporan</a></li><!--end nav-item-->
                    <li class="breadcrumb-item active"><a href="#">Inquiry</a></li>
                </ol>
            </div>
        </div><!--end page-title-box-->
    </div><!--end col-->
</div>


<div class="row">
    <div class="col-12">
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link actives" href="#"><i class="ti ti-report-analytics"></i>&nbsp;Inquiry</a>
            </li>
        </ul>        
    </div><!--end col-->
</div>

<div class="row">
    <div class="col-12">
        <div class="card">     
            <div class="card-header">
                <h6><i class="ti ti-filter"></i> Filter Laporan </h6>
            </div>               
            <div class="card-body">
                <div class="col-lg-12 col-12 mb-2 mb-lg-0">

                    <div class="form-group">
                        <form action="" method="GET">
                            <div class="row">
                                <div class="col-lg-6 col-3 mb-2">
                                    <label for="projectName" class="form-label">Deskripsi LHP:</label>
                                    <input type="text" class="form-control" name="judul_matriks" id="judul_matriks" placeholder="By Deskripsi LHP">  
                                </div>
                                
                                <div class="col-lg-6 col-3 mb-2">
                                    <label for="projectName" class="form-label">Judul Temuan:</label>
                                    <input type="text" class="form-control" name="judul_temuan_besar" id="judul_temuan_besar" placeholder="By Judul Temuan">  
                                </div>

                                <div class="col-lg-6 col-3 mb-2">
                                    <label for="projectName" class="form-label">Judul Rekomendasi:</label>
                                    <input type="text" class="form-control" name="rekomendasi_temuan_besar" id="rekomendasi_temuan_besar" placeholder="By Judul Rekomendasi">  
                                </div>

                                <div class="col-lg-6 col-3 mb-2">
                                    <label for="projectName" class="form-label">Nomor LHP:</label>
                                    <select class="form-select" id="nomor_lhp" name="nomor_lhp">                                        
                                        @foreach($nomorLHP as $dt)
                                            <option value="{{$dt->nomor_lhp}}">{{$dt->nomor_lhp}}</option>                                  
                                        @endforeach
                                    </select>         
                                </div>

                                <div class="col-lg-6 col-3 mb-2">
                                    <label for="projectName" class="form-label">Nomor Reff IDT:</label>
                                    <input type="text" class="form-control" name="no_reff_idt" id="no_reff_idt" placeholder="By No. Reff IDT">  
                                </div>

                                <div class="col-lg-6 col-3 mb-2" title="<div class='text-left'><i class='fa fa-info-circle'></i> Isi tahun dalam format yyyy</div>" data-bs-html="true" data-bs-toggle="tooltip" data-bs-placement="top">
                                    <div class="row">
                                        <div class="col-lg-12 col-12 mb-0">
                                            <label class="form-label">Tahun LHP IHPS:</label><br/>
                                        </div>
                                        <div class="col-lg-6 col-6 mb-1">
                                            <div class="input-group">
                                                <div class="input-group-text font-11 p-2">From</div>
                                                <input type="text" class="form-control" placeholder="yyyy" name="tahun1" id="tahun1">
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-6 mb-1">
                                            <div class="input-group">
                                                <div class="input-group-text font-11 p-2">To</div>
                                                <input type="text" class="form-control" placeholder="yyyy" name="tahun2" id="tahun2">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-3 mb-2">
                                    <label for="projectName" class="form-label">Jenis Temuan:</label>
                                    <select class="form-select" id="jenis_temuan" name="jenis_temuan">  
                                        @foreach($jenisTemuan as $item)
                                            <option value="{{$item->jenis_temuan}}">{{$item->jenis_temuan}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-lg-6 col-3 mb-2">
                                    <label for="projectName" class="form-label">Sifat Rekomendasi:</label>
                                    <select class="form-select" id="sifat" name="sifat">                                        
                                        <option value="">Semua</option>                                  
                                        <option value="Y">Informasi Kerugian Negara</option>                                  
                                        <option value="N">Administrasi</option>
                                    </select>
                                </div>

                                <div class="col-lg-6 col-3 mb-2">
                                    <label for="projectName" class="form-label">Tagging Temuan:</label>
                                    <select class="form-select" id="tagging_temuan" name="tagging_temuan">                                        
                                        @foreach($tagging as $dt)
                                            <option value="{{$dt->tagging_temuan}}">{{$dt->tagging_temuan}}</option>                                  
                                        @endforeach
                                    </select>         
                                </div> <!-- end col -->  

                                <div class="col-lg-6 col-3 mb-2">
                                    <label for="projectName" class="form-label">Status TL RHP:</label>
                                    <select class="form-select" id="status_tlrhp" name="status_tlrhp">  
                                        @foreach($jenisStatus as $item)
                                            <option value="{{$item->kode}}">{{$item->kode}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-lg-6 col-3 mb-2">
                                    <label for="projectName" class="form-label">Status TL Satker:</label>
                                    <select class="form-select" id="status_tlsatker" name="status_tlsatker">  
                                        @foreach($jenisStatus as $item)
                                            <option value="{{$item->kode}}">{{$item->kode}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                

                                @if(session('user')->user_level === 1)
                                <div class="col-lg-6 col-2 mb-2">
                                    <label for="projectName" class="form-label">UNOR:</label>
                                    <select class="form-select" id="unit_organisasi" name="unit_organisasi">                                        
                                        @foreach($unor as $dt)
                                            <option value="{{$dt->singkatan}}">{{$dt->singkatan}}</option>                                  
                                        @endforeach
                                    </select>         
                                </div>

                                
                                <div class="col-lg-6 col-2 mb-2">
                                    <label for="projectName" class="form-label">Satker:</label>
                                    <select class="form-select" id="kode_satker_baru" name="kode_satker_baru">                                        
                                        @foreach($satker as $dt)
                                            <option value="{{$dt->kode}}">{{$dt->nama}}</option>                                  
                                        @endforeach
                                    </select>         
                                </div>
                                @endif
                                
                                <div class="button-items"> 
                                    <button class="btn btn-primary btn-sm" id="display_report" type="button"><i class="fa fa-filter"></i>&nbsp;Display Data</button>
                                    <button class="btn btn-primary btn-sm" type="reset" value="reset"><i class="fa fa-recycle"></i>&nbsp;Bersihkan</button>
                                </div>
                            </div>
                        </form>
                    </div>
                
            </div><!--end card-body-->
        </div><!--end card-->
    </div> <!-- end col -->
</div>
<script src="{{ asset('assets') }}/plugins/select/selectr.min.js"></script>
<script src="{{ asset('assets') }}/js/bootstrap3-typeahead.min.js"></script>
<script type="text/javascript">

new Selectr('#status_tlrhp',{
    multiple: true
});

new Selectr('#status_tlsatker',{
    multiple: true
});

new Selectr('#jenis_temuan',{
    multiple: true
});

new Selectr('#nomor_lhp',{
    multiple: true
});

new Selectr('#tagging_temuan',{
    multiple: true
});

@if(session('user')->user_level === 1)
    new Selectr('#unit_organisasi',{
        multiple: true
    });

    new Selectr('#kode_satker_baru',{
        multiple: true
    });
@endif

$('#nomor_lhp').typeahead({
    source: function (query, process) {
        return $.get("{{ url('lhp-search') }}",
        {
            query: query
        },
        function (data) {
            return process(data);
        });
    },
    afterSelect: function (data) {        
        $('#nomor_lhp').val(data);        
    }
})

$(document).ready(function() {
    
    $('#display_report').click(function(){
        popUp(site_url+"/report/inquiry-display");
    });    
});
</script>

<!-- end page content -->

@endsection