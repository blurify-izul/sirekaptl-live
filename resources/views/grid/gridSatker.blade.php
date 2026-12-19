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
                    <li class="breadcrumb-item active">SATUAN KERJA</li>
                </ol>
            </div>
        </div><!--end page-title-box-->
    </div><!--end col-->
</div>

<div class="row">
    <div class="col-12">
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/status-tl')}}"><i class="ti ti-table"></i>&nbsp;Status TL</a>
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
                <a class="nav-link available" href="{{url('/itjen')}}"><i class="ti ti-table"></i>&nbsp;ITJEN</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/unor')}}"><i class="ti ti-table"></i>&nbsp;UNOR</a>
            </li>
            <li class="nav-item">
                <a class="nav-link actives" href="#"><i class="ti ti-table"></i>&nbsp;SATKER</a>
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
            <div class="card-header"  @if(session('user')->access_type !=="full") style='display:none' @endif >
                <button type="button" class="btn btn-primary btn-sm add-new"><i class="ti ti-plus"></i> Add New</button>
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
        "<a class='dropdown-item' href=\"javascript:deleteThis('"+id+"')\"><i class='ti ti-trash'></i> Delete</a>"+
        "</div>"+
        "</div>"+
        "</div>";

    return action_menu;
}
@endif

function editThis(id)
{
    popUp(site_url+"/direktorat-form/"+id);
}

function deleteThis(id)
{
    Confirm("Apakah anda yakin?", site_url+"/direktorat-delete/"+id);
}

$(document).ready(function() {
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            "url" : "{{ route('satker.index') }}",
        },        
        columns: [
            
            {data: 'kode', name: 'kode', orderable: true, searchable: true},
            {data: 'nama', name: 'nama', orderable: true, searchable: true },
            {data: 'unor.nama', name: 'unor.nama', orderable: true, searchable: true },
            {data: 'lokasi.nama', name: 'lokasi.nama', orderable: true, searchable: true },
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
        "aLengthMenu": [[10, 100, 200, -1], [10, 100, 200, "All"]]
    });
    $.fn.dataTable.ext.errMode = 'none';
    $('.add-new').click(function(){
        popUp(site_url+"/direktorat-form");
    });
});



</script>

<!-- end page content -->

@endsection