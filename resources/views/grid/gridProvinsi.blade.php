@extends('template.header')       
@section('content')    <!-- Page Content-->
<!-- Page-Title -->
<div class="row">
    <div class="col-sm-12">
        <div class="page-title-box">
            <div class="float-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Monev</a>
                    </li><!--end nav-item-->
                    <li class="breadcrumb-item active">Wilayah / Provinsi</li>
                </ol>
            </div>
        </div><!--end page-title-box-->
    </div><!--end col-->
</div>

<div class="row">
    <div class="col-12">
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link actives" href="#"><i class="ti ti-map-2"></i>&nbsp;Provinsi</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/wilayah-kota')}}"><i class="ti ti-map-2"></i>&nbsp;Kota &amp; Kabupaten</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/wilayah-kecamatan')}}"><i class="ti ti-map-2"></i>&nbsp;Kecamatan</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/wilayah-kelurahan')}}"><i class="ti ti-map-2"></i>&nbsp;Kelurahan</a>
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
                                <th>Kode Wilayah</th>                 
                                <th>Nama Provinsi</th>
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

function editThis(id)
{
    popUp(site_url+"/lembaga-form/"+id);
}

function deleteThis(id)
{
    Confirm("Apakah anda yakin?", site_url+"/lembaga-delete/"+id);
}

$(document).ready(function() {
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            "url" : "{{ route('wilayah-provinsi.index') }}",
        },        
        columns: [            
            {data: 'kode_wilayah', name: 'kode_wilayah', orderable: true, searchable: true},
            {data: 'nama', name: 'nama', orderable: true, searchable: true}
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

    $('.add-new').click(function(){
        popUp(site_url+"/lembaga-form");
    });
});



</script>

<!-- end page content -->

@endsection