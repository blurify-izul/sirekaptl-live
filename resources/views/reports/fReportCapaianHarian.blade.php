@extends('template.headerblank')       
@section('content')    <!-- Page Content-->
<!-- Page-Title -->
<div class="page-content-tab page-content-popup">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h6><i class="ti ti-report-analytics"></i> Laporan Capaian Harian</h6>
                    </div><!--end card-header-->
                    <div class="card-body">
                        <div class="table-responsive-sm">
                            <div class="table-responsive-sm">
                                <div class="table-responsive-sm">
                                    <table class="table mb-0 table-bordered data-table">
                                        <thead class="thead-light">
                                            <tr>                                
                                                <th rowspan="2">Kode</th>                                
                                                <th rowspan="2">Kegiatan</th>                               
                                                <th rowspan="2">Tahun</th>          
                                                <th rowspan="2">DIPA</th>                                        
                                                <th rowspan="2">PIU/Direktorat</th>                               
                                                <th rowspan="2">Kategori</th>                                  
                                                <th rowspan="2">Nilai Kontrak</th>                              
                                                <th rowspan="2" class="text-center">Realisasi</th>                                  
                                                <th colspan="2">Sisa Kontrak</th>                                  
                                                <th colspan="3">Capaian Harian</th>                                
                                                <th rowspan="2">Tgl. Capaian</th>     
                                            </tr>
                                            <tr>
                                                <th>Rp</th>                                  
                                                <th>%</th>                                 
                                                <th>Capaian</th>                                 
                                                <th>Hambatan & Kendala</th>                                 
                                                <th>Rekomendasi</th>  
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
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            "url" : "{{ route('capaian-harian-report.index') }}",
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
            {data: 'kontrak.procurement.dipa.total', name: 'kontrak.procurement.dipa.total', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.kontrak.procurement.dipa.total).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },
            {data: 'kontrak.procurement.dipa.awp.direktorat.singkatan', name: 'kontrak.procurement.dipa.awp.direktorat.singkatan', orderable: true, searchable: true},
            {data: 'kontrak.procurement.kategori.nama', name: 'kontrak.procurement.kategori.nama', orderable: true, searchable: true },
            {data: 'kontrak.nilai_kontrak', name: 'kontrak.nilai_kontrak', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.kontrak.nilai_kontrak).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },
            {data: 'sppd_sum_nilai_sp2d_idr', name: 'sppd_sum_nilai_sp2d_idr', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.sppd_sum_nilai_sp2d_idr).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },
            {data: 'kontrak.nilai_kontrak', name: 'kontrak.nilai_kontrak', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    let sisa =row.kontrak.procurement.dipa.total - row.sppd_sum_nilai_sp2d_idr;
                    return Number(sisa).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },
            {data: 'kontrak.nilai_kontrak', name: 'kontrak.nilai_kontrak', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    let prosen = (row.kontrak.procurement.dipa.total - row.sppd_sum_nilai_sp2d_idr) / row.kontrak.procurement.dipa.total * 100;
                    return Math.round(prosen)+"%";
                }
            },
            {data: 'capaian', name: 'capaian', orderable: true, searchable: true},
            {data: 'hambatan', name: 'hambatan', orderable: true, searchable: true},
            {data: 'rekomendasi', name: 'rekomendasi', orderable: true, searchable: true},
            {data: 'rekomendasi', name: 'rekomendasi', orderable: true, searchable: true, render:
                function(data, type, row){
                    return moment(row.tgl_capaian).format('DD/MM/YY');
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
        "fnDrawCallback": function( oSettings ) {
            $('.data-table tbody tr').each( function() {
                this.setAttribute('style', "cursor:pointer");
                this.setAttribute('title', "Klik untuk melihat profile");
            });
        }
    });

    $('.data-table tbody').on('click', 'tr', function () {
        var data = table.row($(this)).data();   
        popUp(site_url+"/profile-kegiatan-detail/"+data.kontrak.procurement.dipa.awp.kegiatan.id);    
    });

    $('.add-new').click(function(){
        popUp(site_url+"/capaian-harian-form");
    });
});

</script>

<!-- end page content -->

@endsection