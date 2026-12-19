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
                                <h5 class="mb-0 mt-0"><i class="ti ti-report-analytics"></i> Laporan Disbursement Plan</h5>
                                <p class="mt-0 mb-0 font-10 ml-2">IDRIP - Monitoring &amp; Evaluation System</p>                                                                             
                            </div><!--end col-->   <!--end col-->
                            
                            <div class="col-md-6">
                                <table class="table table-sm table-borderless mb-0">                                    
                                    <tbody>
                                        <tr>
                                            <td><strong>PIU:</strong></td>
                                            <td><strong>Kegiatan:</strong></td>
                                            <td><strong>Tahun:</strong></td>
                                        </tr>
                                        <tr>
                                            <td id="txtDirektorat"></td>
                                            <td id="txtKegiatan"></td>
                                            <td id="txtTahun"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>                               
                        </div><!--end row-->     
                        <hr/>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive-sm">
                            <div class="table-responsive-sm">
                                <div class="table-responsive-sm">
                                    <table class="table mb-0 table-bordered data-table report-table">
                                        <thead class="thead-light">
                                            <tr>                                
                                                <th rowspan="2">Kode</th>                                
                                                <th rowspan="2">Kegiatan</th>                               
                                                <th rowspan="2">Direktorat</th>                                  
                                                <th rowspan="2">Tahun</th>                                   
                                                <th colspan="2" class="text-center">Anggaran</th>                                
                                                <th colspan="5" class="text-center">Disbursement Plan</th>   
                                            </tr>
                                            <tr>
                                                <th class="text-center">AWP</th>                                
                                                <th class="text-center">DIPA</th>                                
                                                <th class="text-center">Triwulan I</th>                                
                                                <th class="text-center">Triwulan II</th>                                
                                                <th class="text-center">Triwulan II</th>                                
                                                <th class="text-center">Triwulan IV</th>                              
                                                <th class="text-center">Total</th>  
                                            </tr>
                                            <tfoot>
                                                <tr>
                                                    <th colspan="4" class="text-end">Total:<br/>Grand Total:</th>
                                                    <th class="text-end" style="white-space: nowrap"></th>
                                                    <th class="text-end" style="white-space: nowrap"></th>
                                                    <th class="text-end" style="white-space: nowrap"></th>
                                                    <th class="text-end" style="white-space: nowrap"></th>
                                                    <th class="text-end" style="white-space: nowrap"></th>
                                                    <th class="text-end" style="white-space: nowrap"></th>
                                                    <th class="text-end" style="white-space: nowrap"></th>
                                                </tr>
                                            </tfoot>
                                        </thead>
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
            "url" : "{{ route('rencana-disbursement-plan-report.index') }}",
            "data": function (d) {
                d.id_direktorat = window.parent.$("#id_direktorat").val(); 
                d.tahun = window.parent.$("#tahun").val(); 
                d.id_kegiatan = window.parent.$("#id_kegiatan").val(); 
                d.kode_kegiatan = window.parent.$("#kode_kegiatan").val(); 
            }            
        },       
        columns: [            
            {data: 'dipa.awp.kegiatan.kode', name: 'dipa.awp.kegiatan.kode', orderable: true, searchable: true},
            {data: 'dipa.awp.kegiatan.nama_id', name: 'dipa.awp.kegiatan.nama_id', orderable: true, searchable: true},
            {data: 'dipa.awp.direktorat.singkatan', name: 'dipa.awp.direktorat.singkatan', orderable: true, searchable: true},
            {data: 'dipa.tahun', name: 'tahun', orderable: true, searchable: true},
            {data: 'dipa.awp.anggaran_idr', name: 'dipa.awp.anggaran_idr', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.dipa.awp.anggaran_idr).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },
            {data: 'dipa.total', name: 'dipa.total', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.dipa.total).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },
            {data: 'anggaran_q1', name: 'anggaran_q1', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.anggaran_q1).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },
            {data: 'anggaran_q2', name: 'anggaran_q2', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.anggaran_q2).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },
            {data: 'anggaran_q3', name: 'anggaran_q3', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.anggaran_q3).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },
            {data: 'anggaran_q4', name: 'anggaran_q4', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.anggaran_q4).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },
            {data: 'total', name: 'total', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.total).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },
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
        "footerCallback": function (row, data, start, end, display) {
            let api = this.api();
            let intVal = function (i) {
            return typeof i === 'string'
                    ? i.replace(/[\$,]/g, '') * 1
                    : typeof i === 'number'
                    ? i
                    : 0;
            };
            totalAwp = api.column(4, { page: 'current' }).data().reduce((a, b) => intVal(a) + intVal(b), 0);
            totalDipa = api.column(5, { page: 'current' }).data().reduce((a, b) => intVal(a) + intVal(b), 0);
            totalDis1 = api.column(6, { page: 'current' }).data().reduce((a, b) => intVal(a) + intVal(b), 0);
            totalDis2 = api.column(7, { page: 'current' }).data().reduce((a, b) => intVal(a) + intVal(b), 0);
            totalDis3 = api.column(8, { page: 'current' }).data().reduce((a, b) => intVal(a) + intVal(b), 0);
            totalDis4 = api.column(9, { page: 'current' }).data().reduce((a, b) => intVal(a) + intVal(b), 0);
            totalAll = api.column(10, { page: 'current' }).data().reduce((a, b) => intVal(a) + intVal(b), 0);
                        
            api.column(4).footer().innerHTML =  Number(totalAwp).toLocaleString()+"<br/>"+Number("{{$totalAwp->total_idr}}").toLocaleString();
            api.column(5).footer().innerHTML = Number(totalDipa).toLocaleString()+"<br/>"+Number("{{$totalDipa->total_dipa}}").toLocaleString();
            api.column(6).footer().innerHTML = Number(totalDis1).toLocaleString()+"<br/>"+Number("{{$totalDis->total_q1}}").toLocaleString();
            api.column(7).footer().innerHTML = Number(totalDis2).toLocaleString()+"<br/>"+Number("{{$totalDis->total_q2}}").toLocaleString();
            api.column(8).footer().innerHTML = Number(totalDis3).toLocaleString()+"<br/>"+Number("{{$totalDis->total_q3}}").toLocaleString();
            api.column(9).footer().innerHTML = Number(totalDis4).toLocaleString()+"<br/>"+Number("{{$totalDis->total_q4}}").toLocaleString();
            api.column(10).footer().innerHTML = Number(totalAll).toLocaleString()+"<br/>"+Number("{{$totalDis->total_all}}").toLocaleString();
        },
        "initComplete": function(settings, json) {
            $("#txtDirektorat").html(json.data[0].txtDirektorat);
            $("#txtKegiatan").html(json.data[0].txtKegiatan);
            $("#txtTahun").html(json.data[0].txtTahun);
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