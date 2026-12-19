@extends('template.header')       
@section('content')    <!-- Page Content-->
<div class="row">
    <div class="col-sm-12">
        <div class="page-title-box">
            <div class="float-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Monev</a></li><!--end nav-item-->
                    <li class="breadcrumb-item"><a href="#">Laporan</a></li><!--end nav-item-->
                    <li class="breadcrumb-item"><a href="#">Rencana Kerja</a></li><!--end nav-item-->
                    <li class="breadcrumb-item active"><a href="#">Disbursement Plan</a></li>
                </ol>
            </div>
        </div><!--end page-title-box-->
    </div><!--end col-->
</div>


<div class="row">
    <div class="col-12">
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/report/rencana-kegiatan/awp/filter')}}"><i class="ti ti-report-analytics"></i>&nbsp;Laporan AWP</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/report/rencana-kegiatan/dipa/filter')}}"><i class="ti ti-report-analytics"></i>&nbsp;Laporan DIPA</a>
            </li>
            <li class="nav-item">
                <a class="nav-link actives" href="#"><i class="ti ti-report-analytics"></i>&nbsp;Laporan Disbursement Plan</a>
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
                                <div class="col-lg-12">
                                    <div class="col-lg-6 col-6 mb-2">
                                        <label for="projectName" class="form-label">Kegiatan:</label>
                                        <input type="text" class="form-control"  name="nama_id" id="nama_id" placeholder="Ketikan Kode/Nama Kegiatan">  
                                        <input type="hidden" id="id_kegiatan" name="id_kegiatan">                                                
                                        <input type="hidden" id="kode_kegiatan" name="kode_kegiatan">                                                      
                                    </div>    
                                </div>
                                
                                <div class="col-lg-12">
                                    <div class="row">
                                        <div class="col-lg-3 col-3 mb-2">
                                            <label for="projectName" class="form-label">PIU / Direktorat:</label>
                                            <select class="form-select" id="id_direktorat" name="id_direktorat">
                                                
                                                @if((int) session('user')->user_level === 1)
                                                    <option value="">Semua PIU</option>
                                                @endif
    
                                                @foreach($direktorat as $group => $cmp)
                                                    <optgroup label="PMU {{$group}}">
                                                        @foreach($cmp as $cmp)
                                                            <option value="{{$cmp->id}}">{{$cmp->singkatan}}</option>
                                                        @endforeach
                                                    </optgroup>
                                                @endforeach
                                            
                                            </select>
                                        </div>    
    
                                        <div class="col-lg-3 col-3 mb-2">
                                            <label for="projectName" class="form-label">Tahun:</label>
                                            <select class="form-select" id="tahun" name="tahun">
                                                <option value="">Semua</option>
                                                @foreach($tahun as $cmp)
                                                    <option value="{{$cmp->tahun}}">{{$cmp->tahun}}</option>
                                                @endforeach                                        
                                            </select>
                                        </div>
                                    </div>
                                       
                                </div>
                                
                                <div class="button-items"> 
                                    <button class="btn btn-primary btn-sm" id="display_report" type="button"><i class="fa fa-filter"></i>&nbsp;Lihat Laporan</button>
                                    <button class="btn btn-primary btn-sm" type="reset" value="reset"><i class="fa fa-recycle"></i>&nbsp;Bersihkan</button>
                                </div>
                            </div>
                        </form>
                    </div>
                
            </div><!--end card-body-->
        </div><!--end card-->
    </div> <!-- end col -->
</div>

<script src="{{ asset('assets') }}/js/bootstrap3-typeahead.min.js"></script>
<script type="text/javascript">
$('#nama_id').typeahead({
    source: function (query, process) {
        return $.get("{{ url('autosearch-activity') }}", 
        {
            query: query
        },
        function (data) {
            return process(data);
        });
    },
    afterSelect: function (data) {        
        var arr = data.split(', id: ');  
        var arr2 = arr[1].split(', kode: ');        
        
        $('#nama_id').val(arr[0]);
        $('#id_kegiatan').val(arr2[0]);        
        $('#kode_kegiatan').val(arr2[1]);
    }
});
$(document).ready(function() {
    $('#display_report').click(function(){
        popUp(site_url+"/report/rencana-kegiatan/disbursement-plan/display");
    });
});
</script>

<!-- end page content -->

@endsection