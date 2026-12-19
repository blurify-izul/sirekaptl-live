@extends('template.headerblank')       
@section('content')    <!-- Page Content-->
<!-- Page-Title -->
<div class="page-content-tab page-content-popup">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h6><i class="fa fa-search"></i> Pilih Kontrak</h6>
                    </div><!--end card-header-->
                    <div class="card-body">
                        <div class="table-responsive-sm">
                            <div class="table-responsive-sm">
                                <table class="table mb-0 table-bordered data-table">
                                    <thead class="thead-light">
                                        <tr>                                
                                            <tr> 
                                                <th>Kode</th>                                
                                                <th>Kegiatan</th>                           
                                                <th>PIU/Direktorat</th>                             
                                                <th>Tahun</th>                                                    
                                                <th>Nomor Kontrak</th>
                                                <th>Kontraktor</th>
                                                <!-- <th>Kategori</th>-->
                                                <th>Tgl. Mulai</th>
                                                <th>Tgl. Selesai</th>
                                                <th>Durasi</th>
                                                <th>Nilai Kontrak</th>
                                                <th>Status</th>  
                                            </tr>      
                                        </tr>
                                    </thead>
                                </table><!--end /table-->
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
<script type="text/javascript">

$(document).ready(function() {
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            "url" : "{{ route('browse-kontrak.index') }}",
        },        
        columns: [            
            {data: 'procurement.dipa.awp.kegiatan.kode', name: 'procurement.dipa.awp.kegiatan.kode', orderable: true, searchable: true},
            {data: 'procurement.dipa.awp.kegiatan.nama_id', name: 'procurement.dipa.awp.kegiatan.nama_id', orderable: true, searchable: true},
            {data: 'procurement.dipa.awp.direktorat.singkatan', name: 'procurement.dipa.awp.direktorat.singkatan', orderable: true, searchable: true},
            {data: 'procurement.dipa.tahun', name: 'procurement.dipa.tahun', orderable: true, searchable: true },
            {data: 'nomor_kontrak', name: 'nomor_kontrak', orderable: true, searchable: true},
            {data: 'procurement.kontraktor', name: 'procurement.kontraktor', orderable: true, searchable: true},            
            //{data: 'procurement.kategori.nama', name: 'procurement.kategori.nama', orderable: true, searchable: true},            
            {data: 'start_date', name: 'start_date', orderable: true, searchable: true, render:
                function (data, type, row)
                {
                    if(parseInt(row.start_date) > 0)
                    {
                        return moment(row.start_date).format('DD/MM/YY');
                    }
                    else{
                        return "-";
                    }
                    
                }
            },
            {data: 'end_date', name: 'end_date', orderable: true, searchable: true, render:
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
            },
            {data: 'durasi', name: 'durasi', orderable: true, searchable: true, render:
                function (data, type, row)
                {
                    if(parseInt(row.durasi) > 0)
                    {
                        return row.durasi+" bulan"; 
                    }
                    else{
                        return "-";
                    }
                }
            },
            {data: 'nilai_kontrak', name: 'nilai_kontrak', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.nilai_kontrak).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },
            {data: 'kontrak_status', name: 'kontrak_status', orderable: true, searchable: true, render:
                function (data, type, row)
                {
                    let color = "bg-warning";
                    if(row.kontrak_status === "Completed") color = "bg-success";

                    return "<span class='badge "+color+"'>"+row.kontrak_status+"</span>";
                }
            }
        ],
        "order":[[1, "asc"]],
        "pageLength": 10,
        "aLengthMenu": [[10, 100, 200, -1], [10, 100, 200, "All"]],
        "fnDrawCallback": function( oSettings ) {
            $('.data-table tbody tr').each( function() {                
                this.setAttribute('style', "cursor:pointer");
            });
        }
    });
   
    $('.data-table tbody').on('click', 'tr', function () {
        var data = table.row(this).data();
        let exist = false;


        if (typeof window.parent.checkExist == 'function') { 
            exist = window.parent.checkExist(data.id); 
        }

        if(exist){
            showNotif("error", "Kontrak tersebut telah diproses, anda harus pilih yang lainnya!");
        }
        else{

            if(typeof window.parent.reloadList == 'function')
            {
                window.parent.reloadList(data.id, 0); 
            }
            window.parent.$("#nomor_kontrak").val(data.nomor_kontrak);
            window.parent.$("#id_kontrak").val(data.id);
            window.parent.$("#kontraktor").val(data.procurement.kontraktor);
            window.parent.$("#nilai_kontrak").val(Number(data.nilai_kontrak).toLocaleString("en-US", {minimumFractionDigits: 2}));
            window.parent.$("#start_date").val(data.start_date);
            window.parent.$("#end_date").val(data.end_date);

            if(window.parent.$('#modal-iframe').length > 0) {
                window.parent.$('#modal-iframe').iziModal('close');
            }
        }
                  
    });
});

</script>

<!-- end page content -->

@endsection