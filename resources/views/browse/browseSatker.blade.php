@extends('template.headerblank')       
@section('content')    <!-- Page Content-->
<!-- Page-Title -->
<div class="page-content-tab page-content-popup">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h6><i class="fa fa-search"></i> Pilih Satker</h6>
                    </div><!--end card-header-->
                    <div class="card-body">
                        <div class="table-responsive-sm">
                            <table class="table mb-0 table-bordered data-table">
                                <thead class="thead-light">
                                    <tr>                                
                                        <th>Kode</th>                
                                        <th>Nama</th>                                
                                        <th>Unit Organisasi</th>                                
                                        <th>Lokasi</th>                     
                                        <th>Description</th>
                                    </tr>
                                </thead>
                            </table><!--end /table-->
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
            "url" : "{{ route('satker.index') }}",
            /*
            "data": function (d) {
                    d.kota = window.parent.$("#kota_select").val();
                    d.provinsi = window.parent.$("#provinsi_select").val();  
                    d.jenis = window.parent.$("#fasilitas_select").val(); 
            }
            */
        },        
        columns: [
            
            {data: 'kode', name: 'kode', orderable: true, searchable: true},
            {data: 'nama', name: 'nama', orderable: true, searchable: true },
            {data: 'unor.nama', name: 'unor.nama', orderable: true, searchable: true },
            {data: 'lokasi.nama', name: 'lokasi.nama', orderable: true, searchable: true },
            {data: 'description', name: 'description', orderable: true, searchable: true },
            
        ],
        "order":[[0, "asc"]],
        "pageLength": 20,
        "aLengthMenu": [[20, 100, 200], [20, 100, 200]],
        "fnDrawCallback": function( oSettings ) {
            $('.data-table tbody tr').each( function() {                
                this.setAttribute('style', "cursor:pointer");
            });
        }
    });
    $.fn.dataTable.ext.errMode = 'none';

    $('.data-table tbody').on('click', 'tr', function () {
        var data = table.row(this).data();
        let exist = false;

        
        if(exist){
            showNotif("error", "Kegiatan tersebut telah digunakan, anda harus pilih yang lainnya!");
        }
        else{
            window.parent.$("#nama_satker").val(data.kode+" - "+data.nama);            
                if(data.unor == null){
                    window.parent.$("#nama_unor").val("");
                }
                else{
                    window.parent.$("#nama_unor").val(data.unor.nama);
                }

                if(data.lokasi == null){
                    window.parent.$("#nama_lokasi").val("");
                }
                else{
                    window.parent.$("#nama_lokasi").val(data.lokasi.nama);
                }
            window.parent.$("#id_satker").val(data.id);

            if(window.parent.$('#modal-iframe').length > 0) {
                window.parent.$('#modal-iframe').iziModal('close');
            }
        }               
    });  
});



</script>

<!-- end page content -->

@endsection