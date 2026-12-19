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
                    <li class="breadcrumb-item active">Wilayah</li>
                </ol>
            </div>
            <h4 class="page-title"><i class="ti ti-map"></i>&nbsp;Data Wilayah</h4>
        </div><!--end page-title-box-->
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
                                <th>Provinsi</th>                 
                                <th>Kota</th>                 
                                <th>Kecamatan</th>                 
                                <th>Kelurahan</th>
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
            "url" : "{{ route('wilayah.index') }}",
        },        
        columns: [
            
            {data: 'nama_provinsi', name: 'nama_provinsi', orderable: true, searchable: true},
            {data: 'nama_kota', name: 'nama_kota', orderable: true, searchable: true},
            {data: 'nama_kecamatan', name: 'nama_kecamatan', orderable: true, searchable: true},
            {data: 'nama_kelurahan', name: 'nama_kelurahan', orderable: true, searchable: true}
        ],
        
        dom: 'Blfrtip',
        buttons: [{
            extend: "excelHtml5",
            text: "<i class='fa fa-file-excel'></i>&nbsp;Excel",
        }],
        "order":[[0, "asc"]],
        "pageLength": 20,
        "aLengthMenu": [[50, 100, 200], [50, 100, 200]]
    });

    $('.add-new').click(function(){
        popUp(site_url+"/lembaga-form");
    });
});



</script>

<!-- end page content -->

@endsection