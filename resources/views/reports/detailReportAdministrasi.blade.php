@extends('template.headerblank')       
@section('content')    <!-- Page Content-->
<div class="page-content-tab page-content-popup">

    <div class="container-fluid">
       

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h6 class="page-title text-small">Detail Laporan Administrasi</h6>
                    </div><!--end card-header-->
                    <div class="card-body">

                        <div class="col-lg-12">                        
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-lg-12 col-12 mb-2 mb-lg-0">
                                        <div class="form-group">
                                            <div class="row">
                                                
                                                <div class="col-lg-12 col-12 mb-1 mb-lg-0">
                                                    <div class="col-lg-4 col-4 mb-2">
                                                        <label class="form-label">Tanggal Administrasi:</label><br/>
                                                        {{date_format(date_create($edit->tgl_administrasi), "d/m/Y")}}
                                                    </div>
                                                </div>
                                                
                                                <div class="col-lg-12 col-12 mb-1 mb-lg-0">
                                                    <div class="col-lg-4 col-4 mb-1 mb-lg-0">
                                                        <label for="projectName" class="form-label">Description:</label>
                                                        {!! $edit->description !!}
                                                    </div>
                                                </div>

                                                <div class="col-lg-12 col-12 mb-1 mb-lg-0">
                                                    <label for="projectName" class="form-label">Syarat Administrasi:*</label>
                                                    <table class="table table-bordered table-sm">
                                                        <thead class="thead-light">
                                                            <tr>
                                                                <th>Kategori</th>
                                                                <th>Tahapan</th>
                                                                <th>Bobot</th>
                                                                <th>Memenuhi</th>
                                                                <th>Upload Dokumen Pendukung (optional)</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @php
                                                            $x = 0;
                                                            $kategori_temp = "";
                                                            @endphp
                                                            @foreach($bobot_kemajuan as $item)
                                                            @php
                                                            $x++;
                                                            @endphp
                                                            <tr>
                                                                <td>
                                                                    @if($kategori_temp !== $item->kelompok_tahapan)
                                                                        {{$item->kelompok_tahapan}} ({{$item->bobot_prosen_kelompok}}%)
                                                                        @php
                                                                        $kategori_temp = $item->kelompok_tahapan;
                                                                        @endphp
                                                                    @else

                                                                    @endif
                                                                </td>
                                                                <td>{{$x}}. {{$item->tahapan}}
                                                                    <input type="hidden" name="bobot_prosen{{$x}}" id="bobot_prosen{{$x}}" value="{{$item->bobot_prosen_tahapan}}">
                                                                    <input type="hidden" name="id_kemajuan{{$x}}" id="id_kemajuan{{$x}}" value="{{$item->id}}">
                                                                    <input type="hidden" name="id_existing{{$x}}" id="id_existing{{$x}}" value="{{$item->id_existing}}">
                                                                </td>
                                                                <td>{{$item->bobot_prosen_tahapan}}%</td>
                                                                <td>
                                                                    <div class="form-check form-switch form-switch-success">
                                                                        <input disabled class="form-check-input check-bobot" type="checkbox" name="bobot_prosen_real{{$x}}" id="bobot_prosen_real{{$x}}" value="{{$item->bobot_prosen_tahapan}}" @if(!empty($item->bobot_prosen_real) && $item->bobot_prosen_real > 0) checked @endif>
                                                                        <label class="form-check-label">
                                                                            @if(!empty($item->bobot_prosen_real) && $item->bobot_prosen_real > 0) Ya @else Belum @endif
                                                                        </label>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <label for="file_pendukung{{$x}}" id="label_file_pendukung{{$x}}"><i class="ti ti-upload"></i> {{$item->nama_dokumen_pendukung}}<br/>
                                                                        <span class="font-11" id="span_file_{{$x}}">
                                                                            @if(!empty($item->uploaded_file)) 
                                                                            <a href="{{ asset('assets') }}/file_kontrak/{{$item->uploaded_file}}" target="_blank"><span style="color: green">{{$item->uploaded_file}}</span> <i class="fa fa-download"></i></a> 
                                                                            @else
                                                                            Anda belum memilih file
                                                                            @endif
                                                                        </span>
                                                                    </label>
                                                                </td>
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                        <tfoot class="thead-light">
                                                            <tr>
                                                                <th colspan="3" class="text-end">
                                                                    TOTAL
                                                                </th>
                                                                <th>
                                                                   <span id="total_prosen_info">@if(!empty($edit)){{$edit->total_progress}}%@endif</span> 
                                                                </th>
                                                                <th></th>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                    <input type="hidden" name="total_row" id="total_row" value="{{$x}}">
                                                    <input type="hidden" name="total_progress" id="total_progress">
                                                </div>
                                                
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
<script type="text/javascript" src="{{ asset('assets') }}/plugins/datatables/media/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="{{ asset('assets') }}/plugins/datatables/media/js/dataTables.buttons.min.js"></script> 
<script type="text/javascript" src="{{ asset('assets') }}/js/jszip.min.js"></script>
<script type="text/javascript" src="{{ asset('assets') }}/plugins/datatables/media/js/buttons.html5.min.js"></script>
<script type="text/javascript">

function calcProsen()
{
    let totalRow = parseInt($("#total_row").val());
    let totalProsen = 0;
    for(let x = 1; x <= totalRow; x++)
    {
        let bobot_prosen_real = "bobot_prosen_real"+x;
        if($('#'+bobot_prosen_real).is(':checked')) { 
            totalProsen = totalProsen + parseInt($('#'+bobot_prosen_real).val());
        }
    }
    $("#total_prosen_info").html(totalProsen+"%");
    $("#total_progress").val(totalProsen);
}

$(document).ready(function() {
	
    $('.check-bobot').change(function(e) {
        calcProsen();
    });

    calcProsen();
    

    var table = $('.table-sm').DataTable({        
        dom: 'Blfrtip',
        buttons: [{
            extend: "excelHtml5",
            text: "<i class='fa fa-file-excel'></i>&nbsp;Excel",
        }],
        "pageLength": -1,
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching":     false,
        "aLengthMenu": [[-1], ["All"]]
    });
});

</script>

<!-- end page content -->

@endsection