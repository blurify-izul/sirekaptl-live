@extends('template.header')       
@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="page-title-box">
            <div class="float-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">SIREKAPTL</a>
                    </li><!--end nav-item-->
                    <li class="breadcrumb-item active">STATUS TL</li>
                </ol>
            </div>
        </div><!--end page-title-box-->
    </div><!--end col-->
</div>

<div class="row">
    <div class="col-12">
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link actives" href="#"><i class="ti ti-table"></i>&nbsp;Status TL</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/jenis-lhp')}}"><i class="ti ti-table"></i>&nbsp;Jenis LHP</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/jenis-temuan')}}"><i class="ti ti-table"></i>&nbsp;Jenis Temuan</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/tagging-temuan')}}"><i class="ti ti-table"></i>&nbsp;Tagging Temuan</a>
            </li>            
            <li class="nav-item">
                <a class="nav-link available" href="#"><i class="ti ti-table"></i>&nbsp;ITJEN</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/unor')}}"><i class="ti ti-table"></i>&nbsp;UNOR</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/satker')}}"><i class="ti ti-table"></i>&nbsp;SATKER</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/master/jabatan')}}"><i class="ti ti-table"></i>&nbsp;Jabatan</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/lokasi')}}"><i class="ti ti-table"></i>&nbsp;Lokasi/Wilayah</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/master/bank')}}"><i class="ti ti-table"></i>&nbsp;Bank</a>
            </li>            
        </ul>        
    </div><!--end col-->
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive-sm">
                    <table class="table mb-0 table-bordered data-table">
                        <thead class="thead-light">
                            <tr>                                
                                <th>Kode</th>                                
                                <th>Nama</th>                                
                                <th>Description</th>
                            </tr>
                        </thead>
                    </table><!--end /table-->
                </div><!--end /tableresponsive-->
            </div><!--end card-body-->
        </div><!--end card-->
    </div> <!-- end col -->
</div> <!-- end row -->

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
            "url" : "{{ route('status-tl.index') }}",
        },        
        columns: [
            
            {data: 'kode', name: 'kode', orderable: true, searchable: true },
            {data: 'nama', name: 'nama', orderable: true, searchable: true },
            {data: 'description', name: 'description', orderable: true, searchable: true },
            
        ],
        
        dom: 'Blfrtip',
        buttons: [{
            extend: "excelHtml5",
            text: "<i class='fa fa-file-excel'></i>&nbsp;Excel",
        }],
        "order":[[0, "asc"]],
        "pageLength": 10,
        "aLengthMenu": [[10, 100, 200, -1], [10, 100, 200, "All"]]
    });
});



</script>

<!-- end page content -->

@endsection