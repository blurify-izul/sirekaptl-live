@extends('template.headerblank')       
@section('content')    <!-- Page Content-->
<!-- Page-Title -->
<div class="page-content-tab page-content-popup">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body mb-0 pb-0 pt-1"> 
                        <div class="row pb-2">
                            
                            <div class="col-md-6 align-self-center">                                                
                                <h5 class="mb-0 mt-0"><i class="ti ti-report-analytics"></i> Laporan Kegiatan / Annual Work Plan</h5>
                                <p class="mt-0 mb-0 font-10 ml-2">IDRIP - Monitoring &amp; Evaluation System</p>                                                                             
                            </div><!--end col-->   <!--end col-->
                            
                            <div class="col-md-6">
                                <table class="table table-sm table-borderless mb-0">                                    
                                    <tbody>
                                        <tr>
                                            <td><strong>PIU:</strong></td>
                                            <td><strong>Kegiatan:</strong></td>
                                        </tr>
                                        <tr>
                                            <td id="txtDirektorat"></td>
                                            <td id="txtKegiatan"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>                               
                        </div><!--end row-->     
                        <hr/>
                    </div>
                    
                    <div class="card-body mt-0 pt-2">
                        <div class="table-responsive-sm">
                            <div class="table-responsive-sm">
                                <div class="table-responsive-sm">
                                    <table class="table mb-0 table-bordered data-table report-table">
                                        <thead class="thead-light">
                                            <tr>                                
                                                <th rowspan="2">Kode</th>                                
                                                <th rowspan="2">Kegiatan</th>                               
                                                <th rowspan="2">PIU/Direktorat</th>                                        
                                                <th rowspan="2">Periode</th>                                  
                                                <th rowspan="2">Volume</th>                                  
                                                <th rowspan="2">Satuan</th>                                  
                                                <th colspan="3" class="text-center">Anggaran</th>                                
                                                <th rowspan="2" class="text-nowrap">Target Output</th>                                  
                                                <th rowspan="2">Tujuan</th>   
                                            </tr>
                                            <tr>                                
                                                                                
                                                <th class="text-center">IDR</th>                                
                                                <th class="text-center">USD</th>                                
                                                <th class="text-center">Kurs</th>  
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <tr>
                                                <th colspan="6" class="text-end">Total:<br/>Grand Total:</th>
                                                <th class="text-end" style="white-space: nowrap"></th>
                                                <th class="text-end" style="white-space: nowrap"></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                            </tr>
                                            
                                        </tfoot>
                                    </table><!--end /table-->
                                </div><!--end /tableresponsive-->
                            </div><!--end /table-->
                        </div><!--end /tableresponsive-->
                    </div><!--end card-body-->
                </div><!--end card-->
            </div> <!-- end col -->
        </div> <!-- end row -->
    </div>
</div>

<script type="text/javascript" src="{{ asset('assets') }}/plugins/datatables/media/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="{{ asset('assets') }}/plugins/datatables/media/js/dataTables.buttons.min.js"></script> 
<script type="text/javascript" src="{{ asset('assets') }}/js/jszip.min.js"></script>
<script type="text/javascript" src="{{ asset('assets') }}/plugins/datatables/media/js/buttons.html5.min.js"></script>
<script type="text/javascript" src="{{ asset('assets') }}/plugins/datatables/media/js/dataTables.print.min.js"></script>
<script type="text/javascript">

$(document).ready(function() {
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            "url" : "{{ route('rencana-awp-report.index') }}",
            "data": function (d) {
                d.id_direktorat = window.parent.$("#id_direktorat").val(); 
                d.id_kegiatan = window.parent.$("#id_kegiatan").val(); 
                d.kode_kegiatan = window.parent.$("#kode_kegiatan").val(); 
            }            
        },       
        columns: [            
            {data: 'kegiatan.kode', name: 'kegiatan.kode', orderable: true, searchable: true},
            {data: 'kegiatan.nama_id', name: 'kegiatan.nama_id', orderable: true, searchable: true},
            {data: 'direktorat.singkatan', name: 'direktorat.singkatan', orderable: true, searchable: true},
            {data: 'start_date', name: 'start_date', orderable: true, searchable: true, className:"text-nowrap", render:
                function (data, type, row)
                {
                    return moment(row.start_date).format('DD/MM/YY')+" - "+moment(row.end_date).format('DD/MM/YY');
                }
            },
            {data: 'volume', name: 'volume', orderable: true, searchable: true },
            {data: 'satuan', name: 'satuan', orderable: true, searchable: true },
            {data: 'anggaran_idr', name: 'anggaran_idr', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.anggaran_idr).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },
            {data: 'anggaran_usd', name: 'anggaran_usd', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.anggaran_usd).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },
            {data: 'kurs_usd', name: 'kurs_usd', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.kurs_usd).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },
            {data: 'target_output', name: 'target_output', orderable: true, searchable: true },
            {data: 'tujuan', name: 'tujuan', orderable: true, searchable: true },
        ],
        
        dom: 'Blfrtip',
        buttons: [
            {
                extend: "excelHtml5",
                text: "<i class='fa fa-file-excel'></i>&nbsp;Excel",
            },
            {
                extend: "print",
                text: "<i class='fa fa-print'></i>&nbsp;Print",
            }     
        ],
        "order":[[0, "asc"]],
        "pageLength": 20,
        "aLengthMenu": [[20, 100, 200, -1], [20, 100, 200, "All"]],
        "footerCallback": function (row, data, start, end, display)
        {
            let api = this.api();
            let intVal = function (i) {
            return typeof i === 'string'
                    ? i.replace(/[\$,]/g, '') * 1
                    : typeof i === 'number'
                    ? i
                    : 0;
            };

            subTotalIDR = api.column(6, { page: 'current' }).data().reduce((a, b) => intVal(a) + intVal(b), 0);
            subTotalUSD = api.column(7, { page: 'current' }).data().reduce((a, b) => intVal(a) + intVal(b), 0);

            api.column(6).footer().innerHTML =  Number(subTotalIDR).toLocaleString("en-US", {minimumFractionDigits: 2})+"<br/>"+Number("{{$total->total_idr}}").toLocaleString("id-ID", {minimumFractionDigits: 2});
            api.column(7).footer().innerHTML = Number(subTotalUSD).toLocaleString("en-US", {minimumFractionDigits: 2})+"<br/>"+Number("{{$total->total_usd}}").toLocaleString("en-US", {minimumFractionDigits: 2});

            //api.column(7).footer().innerHTML = "{{$total->total_usd}}";
        },
        "initComplete": function(settings, json) {
            $("#txtDirektorat").html(json.data[0].txtDirektorat);
            $("#txtKegiatan").html(json.data[0].txtKegiatan);
        },
        "ordering":false,
        "searching":false,
        "paging":false,
        "info": false,
    });
});


</script>

<!-- end page content -->

@endsection