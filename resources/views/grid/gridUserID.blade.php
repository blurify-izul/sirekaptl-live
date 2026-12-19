@extends('template.header')       
@section('content')    <!-- Page Content-->
<!-- Page-Title -->
<div class="row">
    <div class="col-sm-12">
        <div class="page-title-box">
            <div class="float-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">MONEV</a>
                    </li><!--end nav-item-->
                    <li class="breadcrumb-item"><a href="#">Utilitas</a>
                    </li><!--end nav-item-->
                    <li class="breadcrumb-item active">User Management</li>
                </ol>
            </div>
        </div><!--end page-title-box-->
    </div><!--end col-->
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <button class="btn btn-primary btn-sm add-new"><i class="ti ti-plus"></i>&nbsp;Add New</button>
            </div><!--end card-header-->
            <div class="card-body">
                <div class="table-responsive-sm">
                    <table class="table mb-0 table-bordered data-table">
                        <thead class="thead-light">
                            <tr>
                                <th>Email</th>
                                <th>Name</th>
                                <th>User Type</th>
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
function action_menu(email)
{
    var action_menu = "<div class='float-end'>"+                                   
        "<div class='dropdown d-inline-block'>"+ 
        "<a class='dropdown-toggle' id='dLabel1' data-bs-toggle='dropdown' href='#' role='button' aria-haspopup='false' aria-expanded='false'>"+
        "<i class='las la-ellipsis-v font-24 text-muted'></i>"+ 
        "</a>"+
        "<div class='dropdown-menu dropdown-menu-end' aria-labelledby='dLabel1'>"+ 
        "<a class='dropdown-item' href=\"javascript:editThis('"+email+"')\"><i class='ti ti-pencil'></i> Edit</a>"+ 
        "<a class='dropdown-item' href=\"javascript:deleteThis('"+email+"')\"><i class='ti ti-trash'></i> Delete</a>"+
        "</div>"+
        "</div>"+
        "</div>";

    return action_menu;
}

function editThis(email)
{
    popUp(site_url+"/utilitas-user-form/"+email);
}

function deleteThis(email)
{
    Confirm("Apakah anda yakin ingin menghapus data ini?", site_url+"/utilitas-user-delete/"+email);
}

$(document).ready(function() {
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            "url" : "{{ route('userlist.index') }}",
        },        
        columns: [
            {data: 'email', name: 'email', orderable: true, searchable: true },
            {data: 'name', name: 'name', orderable: true, searchable: true },
            {data: 'user_level', name: 'user_level', orderable: true, searchable: true },
            {data: 'id', name: 'id', width:"20px", sortable:false, render:
                function(data, type, row)
                {
                    return action_menu(row.email);
                }
            }
        ],
        dom: 'Blfrtip',
        buttons: [{
            extend: "excelHtml5",
            text: "<i class='fa fa-file-excel'></i>&nbsp;Excel",
        }],
        columnDefs:[
            
            {
                "targets": 2,
                "data": "creator",
                "render": function(dt, type, row) {
                    if(parseFloat(row.user_level) === 1)
                    {
                        return "Super User";
                    }
                    else if(parseFloat(row.user_level) === 4)
                    {
                        return "Administrator";
                    }
                    else if(parseFloat(row.user_level) === 2)
                    {
                        return "User View Only";
                    }
                    else{
                        return "Operator PIU";
                    }
                }
            }          
        ],
        "order":[[0, "desc"]],
        "pageLength": 10,
        "aLengthMenu": [[10, 100, 200], [10, 100, 200]]
    });

    $('.add-new').click(function(){
        popUp(site_url+"/utilitas-user-form");
    });

});



</script>

<!-- end page content -->

@endsection