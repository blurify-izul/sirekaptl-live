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
                                <div class="table-responsive-sm">
                                    <table class="table mb-0 table-bordered data-table">
                                        <thead class="thead-light">
                                            <tr>                                
                                                <th>No</th>                                
                                                <th>Nomor LHP</th>                                
                                                <th>Tahun LHP IPS</th>
                                                <th>Jenis LHP</th>
                                                <th>Tagging Temuan</th>
                                                <th>Judul Matriks</th>
                                            </tr>
                                        </thead>
                                    </table><!--end /table-->
                                </div><!--end /table-->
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
            "url" : "{{ route('browse-lhp.index') }}",
        },        
        columns: [            
            {data: 'serial_number', name: 'serial_number', orderable: true, searchable: true },
            {data: 'nomor_lhp', name: 'nomor_lhp', orderable: true, searchable: true },
            {data: 'tahun', name: 'tahun', orderable: true, searchable: true },
            {data: 'jenis', name: 'jenis', orderable: true, searchable: true },
            {data: 'tagging_temuan', name: 'tagging_temuan', orderable: true, searchable: true },
            {data: 'description', name: 'description', orderable: true, searchable: true }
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
        window.parent.$("#nomor_lhp").val(data.nomor_lhp);
        window.parent.$("#nomor_lhp").val(data.nomor_lhp);
        window.parent.$("#tahun").val(data.tahun);
        window.parent.$("#id_lhp").val(data.id);
        window.parent.$("#tagging_temuan").val(data.tagging_temuan);
        
        if(window.parent.$('#modal-iframe').length > 0) {
            window.parent.$('#modal-iframe').iziModal('close');
        }
                  
    });
});

</script>

<!-- end page content -->

@endsection