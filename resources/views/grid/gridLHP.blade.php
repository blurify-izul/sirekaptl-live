@extends('template.header')       
@section('content')    <!-- Page Content-->
<!-- Page-Title -->
<div class="row">
    <div class="col-sm-12">
        <div class="page-title-box">
            <div class="float-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">SIREKAPTL</a>
                    </li><!--end nav-item-->
                    <li class="breadcrumb-item active">DATA LHP</li>
                </ol>
            </div>
        </div><!--end page-title-box-->
    </div><!--end col-->
</div>

<div class="row">
    <div class="col-12">
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link active" href="#"><i class="ti ti-file"></i>&nbsp;Data LHP</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/data-temuan')}}"><i class="ti ti-search"></i>&nbsp;Data Temuan</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/data-rekomendasi')}}"><i class="ti ti-thumb-up"></i>&nbsp;Data Rekomendasi</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/plot-rekom-satker')}}"><i class="ti ti-user-plus"></i>&nbsp;Plot Rekomendasi Satker</a>
            </li>
        </ul>        
    </div><!--end col-->
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header"  @if(session('user')->access_type !=="full") style='display:none' @endif >
                <button type="button" class="btn btn-primary btn-sm add-new"><i class="ti ti-plus"></i> Add New</button>
                <a class="btn btn-outline-success btn-sm" href="{{ url('/import-lhp') }}"><i class="ti ti-upload"></i> Import Excel LHP</a>
            </div><!--end card-header-->
            <div class="card-body">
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
                                <th></th>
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

@if(session('user')->access_type !=="full")
function action_menu(id)
{
    return "<i class='las la-ellipsis-v font-24 text-muted disabled'></i>";
}
@else
function action_menu(id)
{
    var action_menu = "<div class='float-end'>"+                                   
        "<div class='dropdown d-inline-block'>"+ 
        "<a class='dropdown-toggle' id='dLabel1' data-bs-toggle='dropdown' href='#' role='button' aria-haspopup='false' aria-expanded='false'>"+
        "<i class='las la-ellipsis-v font-24 text-muted'></i>"+ 
        "</a>"+
        "<div class='dropdown-menu dropdown-menu-end' aria-labelledby='dLabel1'>"+ 
        "<a class='dropdown-item' href=\"javascript:editThis('"+id+"')\"><i class='ti ti-pencil'></i> Edit</a>"+ 
        "</div>"+
        "</div>"+
        "</div>";

    return action_menu;
}
@endif

function editThis(id)
{
    popUp(site_url+"/data-lhp-form/"+id);
}


$(document).ready(function() {
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            "url" : "{{ route('data-lhp.index') }}",
        },        
        columns: [
            
            {data: 'serial_number', name: 'serial_number', orderable: true, searchable: true },
            {data: 'nomor_lhp', name: 'nomor_lhp', orderable: true, searchable: true },
            {data: 'tahun', name: 'tahun', orderable: true, searchable: true },
            {data: 'jenis', name: 'jenis', orderable: true, searchable: true },
            {data: 'tagging_temuan', name: 'tagging_temuan', orderable: true, searchable: true },
            {data: 'description', name: 'description', orderable: true, searchable: true },
            {data: 'id', name: 'id', width:"20px", sortable:false, render:
                function(data, type, row)
                {
                    return action_menu(row.id);
                }
            }
        ],
        
        dom: 'Blfrtip',
        buttons: [{
            extend: "excelHtml5",
            text: "<i class='fa fa-file-excel'></i>&nbsp;Excel",
        }],
        "order":[[0, "asc"]],
        "pageLength": 10,
        "aLengthMenu": [[10, 100, 200, -1], [10, 100, 200, "Semua"]]
    });
    $.fn.dataTable.ext.errMode = 'none';
    
    $('.add-new').click(function(){
        popUp(site_url+"/data-lhp-form");
    });
});



</script>

<!-- end page content -->

@endsection
