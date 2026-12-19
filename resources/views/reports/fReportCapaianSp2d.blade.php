@extends('template.headerblank')       
@section('content')    <!-- Page Content-->
<!-- Page-Title -->
<div class="page-content-tab page-content-popup">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h6><i class="ti ti-report-analytics"></i> Laporan Serapan Keuangan</h6>
                    </div><!--end card-header-->
                    <div class="card-body">
                        <div class="table-responsive-sm">
                            <div class="table-responsive-sm">
                                <div class="table-responsive-sm">
                                    <table class="table mb-0 table-bordered data-table">
                                        <thead class="thead-light">
                                            <tr>                                
                                                <th>Kode</th>                                
                                                <th>Kegiatan</th>                               
                                                <th>Tahun</th>                                   
                                                <th>PIU/Direktorat</th>                       
                                                <th>No. Kontrak</th>                            
                                                <th>No. SP2D</th>                                        
                                                <th>Beneficiery</th>                                  
                                                <th>Nilai Kontrak</th>                           
                                                <th>Ke</th>                           
                                                <th>Nilai SP2D</th>                           
                                                <th>Tgl SP2D</th>
                                            </tr>
                                            <tfoot>
                                                <tr>
                                                    <th colspan="6" class="text-end">Total:<br/>Grand Total:</th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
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
            "url" : "{{ route('capaian-sp2d-report.index') }}",
            "data": function (d) {
                d.start_date = window.parent.$("#start_date").val();
                d.end_date = window.parent.$("#end_date").val();  
                d.id_direktorat = window.parent.$("#id_direktorat").val(); 
                d.id_kegiatan = window.parent.$("#id_kegiatan").val(); 
                d.kode_kegiatan = window.parent.$("#kode_kegiatan").val(); 
            }            
        },       
        columns: [            
            {data: 'kontrak.procurement.dipa.awp.kegiatan.kode', name: 'kontrak.procurement.dipa.kegiatan.kode', orderable: true, searchable: true},
            {data: 'kontrak.procurement.dipa.awp.kegiatan.nama_id', name: 'kontrak.procurement.dipa.awp.kegiatan.nama_id', orderable: true, searchable: true},
            {data: 'kontrak.procurement.dipa.tahun', name: 'kontrak.procurement.dipa.tahun', orderable: true, searchable: true },
            {data: 'kontrak.procurement.dipa.awp.direktorat.singkatan', name: 'kontrak.procurement.dipa.awp.direktorat.singkatan', orderable: true, searchable: true},
            {data: 'kontrak.nomor_kontrak', name: 'kontrak.nomor_kontrak', orderable: true, searchable: true },
            {data: 'nomor_sp2d', name: 'nomor_sp2d', orderable: true, searchable: true },
            {data: 'kontrak.procurement.kontraktor', name: 'kontrak.procurement.kontraktor', orderable: true, searchable: true },
            {data: 'kontrak.nilai_kontrak', name: 'kontrak.nilai_kontrak', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.kontrak.nilai_kontrak).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },            
            {data: 'nomor_urut', name: 'nomor_urut', orderable: true, searchable: true, className: 'text-end' },
            {data: 'nilai_sp2d_idr', name: 'nilai_sp2d_idr', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.nilai_sp2d_idr).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },            
            {data: 'tgl_sp2d', name: 'tgl_sp2d', orderable: true, searchable: true,  className: 'text-center', render:
                function (data, type, row)
                {
                    if(parseInt(row.end_date) > 0)
                    {
                        return moment(row.end_date).format('DD/MM/YY');
                    }
                    else{
                        return "-";
                    }
                    
                }
            }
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
            totalNilai = api.column(7, { page: 'current' }).data().reduce((a, b) => intVal(a) + intVal(b), 0);
            totalSppd = api.column(9, { page: 'current' }).data().reduce((a, b) => intVal(a) + intVal(b), 0);
            api.column(7).footer().innerHTML =  Number(totalNilai).toLocaleString("en-US", {minimumFractionDigits: 2})+"<br>"+Number("{{$totalKontrak->total_nilai}}").toLocaleString("en-US", {minimumFractionDigits: 2});
            api.column(9).footer().innerHTML =  Number(totalSppd).toLocaleString("en-US", {minimumFractionDigits: 2})+"<br>"+Number("{{$totalSppd->total_sppd}}").toLocaleString("en-US", {minimumFractionDigits: 2});
        }
    });
});


</script>

<!-- end page content -->

@endsection