@extends('template.header')       
@section('content')    <!-- Page Content-->

<!-- Page-Title -->
<div class="row">
    <div class="col-sm-12">
        <div class="page-title-box">
            <div class="float-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">SIREKAPTL</a></li><!--end nav-item-->
                    <li class="breadcrumb-item"><a href="#">Tindak Lanjut LHP</a></li>
                    <li class="breadcrumb-item active">List LHP</li>
                </ol>
            </div>
        </div><!--end page-title-box-->
    </div><!--end col-->
</div>


<div class="row">
    <div class="col-12">
        <ul class="nav nav-tabs">
            @if((int) session('user')->user_level === 5)
            <li class="nav-item">
                <a class="nav-link actives" href="#"><i class="ti ti-checkbox"></i>&nbsp;List LHP Satker {{session('satker_login')->nama}}</a>
            </li>
            @else
            <li class="nav-item">
                <a class="nav-link actives" href="#"><i class="ti ti-checkbox"></i>&nbsp;List LHP</a>
            </li>
            @endif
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
                                <th>#&nbsp;&nbsp;&nbsp;&nbsp;</th>  
                                <th>Tahun</th>  
                                <th class="text-nowrap">Laporan Hasil Pemeriksaan</th>  
                                <th class="text-nowrap">Deskripsi</th>  
                                <th class="bg-success" style="width: 35px; color: #fff">SS</th>  
                                <th class="bg-warning" style="width: 35px; color: #fff">BS</th>                         
                                <th class="bg-danger" style="width: 35px; color: #fff">BT</th>                         
                                <th class="bg-blue" style="width: 50px; color: #fff">TPTD</th>                         
                                <th>UNOR</th>                         
                                <th>UKI</th>                         
                                <th>ITJEN</th>        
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
        "<a class='dropdown-item' href=\"javascript:editThis('"+id+"')\"><i class='ti ti-pencil'></i> Ubah</a>"+ 
        "<a class='dropdown-item' href=\"javascript:submitThis('"+id+"')\"><i class='ti ti-checkbox'></i> Kirim</a>"+ 
        "<a class='dropdown-item' href=\"javascript:deleteThis('"+id+"')\"><i class='ti ti-trash'></i> Hapus</a>"+
        "</div>"+
        "</div>"+
        "</div>";

    return action_menu;
}
@endif

function editThis(id)
{
    popUp(site_url+"/level0-form/"+id);
}

function submitThis(id)
{
    Confirm("Proses ini akan melanjutkan ke tahap approval, anda tidak bisa mengembalikan tahapan ini apakah anda yakin?", site_url+"/permohonan-submit/"+id);
}

function deleteThis(id)
{
    Confirm("Apakah anda yakin?", site_url+"/permohonan-delete/"+id);
}

$(document).ready(function() {
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            "url" : "{{ route('level0.index') }}",
        },        
        columns: [
            {data: 'serial_number', name: 'serial_number', orderable: true, searchable: true, render:
                function (data, type, row)
                {
                    return row.serial_number+". ";
                }
            },
            {data: 'tahun', name: 'tahun', orderable: true, searchable: true},
            {data: 'nomor_lhp', name: 'nomor_lhp', orderable: true, searchable: true, 
            filter: [
                function ( data, type, row) {
                    return row.description;
                },
                function ( data, type, row) {
                    return row.description;
                }
            ],                
            render:
                function (data, type, row)
                {
                    return "<a href='javascript:editThis("+row.id+")' class='text-danger font-14'><i class='fa fa-inbox'></i> "+row.nomor_lhp+"</a><br/>"+
                    "<span class='badge badge-info bg-blue'>Jenis: "+row.nama_jenis+"</span>";
                },
            },
            {data: 'description', name: 'description', orderable: true, searchable: true},
            {data: 'status_ss', name: 'status_ss', orderable: true, searchable: true},
            {data: 'status_bs', name: 'status_bs', orderable: true, searchable: true},
            {data: 'status_bt', name: 'status_bt', orderable: true, searchable: true},
            {data: 'status_tptd', name: 'status_tptd', orderable: true, searchable: true},
            {data: 'status_unor', name: 'status_unor', orderable: true, searchable: true},
            {data: 'status_uki', name: 'status_uki', orderable: true, searchable: true},
            {data: 'status_itjen', name: 'status_itjen', orderable: true, searchable: true}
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
        popUp(site_url+"/permohonan-form");
    });
});



</script>

<!-- end page content -->

@endsection