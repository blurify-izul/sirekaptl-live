@extends('template.header')       
@section('content')    <!-- Page Content-->
<!-- Page-Title -->
<div class="row">
    <div class="col-sm-12">
        <div class="page-title-box">
            <div class="float-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">SIREKAPTL</a></li><!--end nav-item-->
                    <li class="breadcrumb-item"><a href="#">Unor Monitoring</a></li><!--end nav-item-->
                    <li class="breadcrumb-item active">TL Baru</li>
                </ol>
            </div>
        </div><!--end page-title-box-->
    </div><!--end col-->
</div>

<div class="row">
    <div class="col-12">
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link actives" href="#"><i class="ti ti-table"></i>&nbsp;TL Baru</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="#"><i class="ti ti-table"></i>&nbsp;TL Belum Memadai</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="#"><i class="ti ti-table"></i>&nbsp;TL Sudah Memadai</a>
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
                                <th rowspan="2">Nomor LHP</th>                                
                                <th rowspan="2">No. Reff IDT/LHP</th>                        
                                <th rowspan="2">Judul LHP</th>                                
                                <th rowspan="2">Temuan</th>                                                                
                                <th rowspan="2">Rekomendasi</th>                                                                
                                <th colspan="2">Nilai Rekomendasi</th>                                                           
                                <th rowspan="2">Satker / Unor</th>                                                    
                                <th rowspan="2">Uraian TL</th>                                                           
                                <th colspan="2">Nilai TL</th>
                                <th rowspan="2">Status</th>
                                <th rowspan="2"></th>
                            </tr>
                            <tr>
                                <th>Rp</th>                         
                                <th><i class="ti ti-currency-dollar"></i></th>                         
                                <th><i class="ti ti-currency-euro"></i></th>
                                <th>Rp</th>                         
                                <th><i class="ti ti-currency-dollar"></i></th>                         
                                <th><i class="ti ti-currency-euro"></i></th>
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
        "<a class='dropdown-item' href=\"javascript:editThis('"+id+"')\"><i class='ti ti-search'></i> View Detail</a>"+
        "</div>"+
        "</div>"+
        "</div>";

    return action_menu;
}
@endif

function editThis(id)
{
    showNotif("warning", "Masih pengerjaan");
    //popUp(site_url+"/direktorat-form/"+id);
}

function deleteThis(id)
{
    showNotif("warning", "Masih pengerjaan");
    //Confirm("Apakah anda yakin?", site_url+"/direktorat-delete/"+id);
}

$(document).ready(function() {
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            "url" : "{{ route('monitoring-unor.index') }}",
        },        
        columns: [
            
            {data: 'lhp.nomor_lhp', name: 'lhp.nomor_lhp', orderable: true, searchable: true },
            {data: 'rekomendasi_satker.rekomendasi.no_reff_idt', name: 'rekomendasi_satker.rekomendasi.no_reff_idt', orderable: true, searchable: true, render:
                function(data, type, row)
                {
                    return row.rekomendasi_satker.rekomendasi.no_reff_idt+"/"+row.rekomendasi_satker.rekomendasi.no_reff_lhp;
                }
            },
            {data: 'lhp.description', name: 'lhp.description', orderable: true, searchable: true },
            {data: 'rekomendasi_satker.rekomendasi.rekomendasi', name: 'rekomendasi_satker.rekomendasi.rekomendasi', orderable: true, searchable: true },
            {data: 'rekomendasi_satker.rekomendasi.nilai_rekomendasi_idr', name: 'rekomendasi_satker.rekomendasi.nilai_rekomendasi_idr', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.rekomendasi_satker.rekomendasi.nilai_rekomendasi_idr).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },
            {data: 'rekomendasi_satker.rekomendasi.nilai_rekomendasi_usd', name: 'rekomendasi_satker.rekomendasi.nilai_rekomendasi_usd', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.rekomendasi_satker.rekomendasi.nilai_rekomendasi_usd).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },
            {data: 'rekomendasi_satker.rekomendasi.nilai_rekomendasi_eu', name: 'rekomendasi_satker.rekomendasi.nilai_rekomendasi_eu', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.rekomendasi_satker.rekomendasi.nilai_rekomendasi_eu).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },
            {data: 'satker.nama', name: 'satker.nama', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return row.satker.kode+" - "+row.satker.nama+"<br/>"+row.satker.unor.nama;
                }
            },
            {data: 'uraian_tl', name: 'uraian_tl', orderable: true, searchable: true },
            {data: 'nilai_tl_idr', name: 'nilai_tl_idr', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.nilai_tl_idr).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },
            {data: 'nilai_tl_usd', name: 'nilai_tl_usd', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.nilai_tl_usd).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },
            {data: 'nilai_tl_eu', name: 'nilai_tl_eu', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.nilai_tl_eu).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },
            {data: 'workflow_status', name: 'workflow_status', orderable: true, searchable: true, render:
                function(data, type, row)
                {
                    return "<span class='badge bg-blue'>Baru</span>";
                }
            },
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
    
});



</script>

<!-- end page content -->

@endsection