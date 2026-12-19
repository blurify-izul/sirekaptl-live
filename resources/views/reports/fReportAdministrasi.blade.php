@extends('template.headerblank')       
@section('content')    <!-- Page Content-->
<!-- Page-Title -->
<div class="page-content-tab page-content-popup">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h6><i class="ti ti-report-analytics"></i> Laporan Administrasi</h6>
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
                                                <th>Tgl. Administrasi</th>                                        
                                                <th>No. Procurement</th>                                  
                                                <th>Kontraktor</th>                                         
                                                <th>Kategori</th>                                  
                                                <th>Progress</th>                                  
                                                <th>Status</th>  
                                            </tr>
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
    console.log(window.parent.$("#id_direktorat").val());
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            "url" : "{{ route('administrasi-report.index') }}",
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
            {data: 'kontrak.tgl_administrasi', name: 'kontrak.tgl_administrasi', orderable: true, searchable: true, render:
                function(data, type, row){
                    return moment(row.tgl_administrasi).format('DD/MM/YY');
                }
            },
            {data: 'kontrak.procurement.nomor', name: 'kontrak.procurement.nomor', orderable: true, searchable: true },
            {data: 'kontrak.procurement.kontraktor', name: 'kontrak.procurement.kontraktor', orderable: true, searchable: true },
            {data: 'kontrak.procurement.kategori.nama', name: 'kontrak.procurement.kategori.nama', orderable: true, searchable: true },
            {data: 'total_progress', name: 'total_progress', orderable: true, searchable: true, render:
                function (data, type, row)
                {
                    if(parseFloat(row.total_progress) >= 100) {
                        return "<span class='badge bg-success'>"+row.total_progress+"%</span>";
                    }
                    else{
                        return "<span class='badge bg-danger'>"+row.total_progress+"%</span>";
                    }
                }
            },
            {data: 'status', name: 'status', orderable: true, searchable: true }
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
        "fnDrawCallback": function( oSettings ) {
            $('.data-table tbody tr').each( function() {
                this.setAttribute('style', "cursor:pointer");
                this.setAttribute('title', "Klik untuk melihat detail");
            });
        }
    });

    $('.data-table tbody').on('click', 'tr', function () {
        var data = table.row($(this)).data();   
        popUp(site_url+"/report/capaian-kegiatan/administrasi/detail/"+data.kontrak.id);    
    });
});

</script>

<!-- end page content -->

@endsection