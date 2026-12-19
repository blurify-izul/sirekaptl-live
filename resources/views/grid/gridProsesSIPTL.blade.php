@extends('template.header')       
@section('content')    <!-- Page Content-->
<!-- Page-Title -->

<style>
    table.data-table tbody td {
        vertical-align: top;
    }
</style>
<div class="row">
    <div class="col-sm-12">
        <div class="page-title-box">
            <div class="float-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">SIREKAPTL</a></li><!--end nav-item-->
                    <li class="breadcrumb-item"><a href="#">Update Status SIPTL</a></li><!--end nav-item-->
                    <li class="breadcrumb-item active">TL Untuk Proses SIPTL</li>
                </ol>
            </div>
        </div><!--end page-title-box-->
    </div><!--end col-->
</div>

<div class="row">
    <div class="col-12">
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link actives" href="#"><i class="ti ti-table"></i>&nbsp;TL Memadai ITJEN (Perlu Update Status SIPTL)</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/terupdate-siptl')}}"><i class="ti ti-table"></i>&nbsp;TL Yang Telah Update Status SIPTL</a>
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
                                <th>#</th>                         
                                <th>Nomor LHP</th>                                
                                <th>Judul LHP</th>                                
                                <th>Temuan &amp; Rekomendasi</th>                                                                
                                <th class="text-nowrap">Nilai Rekomendasi</th>                                                           
                                <th class="text-nowrap">Nilai UNOR</th>                                                           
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
                "<a class='dropdown-toggle' id='dLabel1' data-bs-toggle='dropdown' href='#' role='button' aria-haspopup='false' aria-expanded='false'><i class='las la-ellipsis-v font-24 text-muted'></i></a>"+
                
                "<div class='dropdown-menu dropdown-menu-end' aria-labelledby='dLabel1'>"+ 
                    "<a class='dropdown-item' href=\"javascript:updateSIPTL('"+id+"')\"><i class='ti ti-checkbox'></i> Update Status SIPTL</a>"+
                
                "</div>"+

                
            "</div>"+
        "</div>";

    return action_menu;
}
@endif

function detail(id)
{
    popUp(site_url+"/detail-tl/"+id);
}


function updateSIPTL(id)
{
    popUp(site_url+"/update-siptl-form/"+id);
}


let assets_url = "{{ asset('assets') }}";
$(document).ready(function() {
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            "url" : "{{ route('update-siptl.index') }}",
        },        
        columns: [
            {data: 'serial_number', name: 'serial_number', orderable: true, searchable: true },
            {data: 'nomor_lhp', name: 'nomor_lhp', orderable: true, searchable: true, render:
                function(data, type, row)
                {
                    return "<strong>Nomor LHP:</strong><br>"+row.nomor_lhp+"<br><strong>Nomor Reff. IDT:</strong><br>"+
                        row.no_reff_idt+"<br><strong>Nomor Reff. LHP:</strong><br>"+
                        row.no_reff_lhp;
                }
            },
            {data: 'description', name: 'description', orderable: true, searchable: true },
            {data: 'temuan', name: 'temuan.temuan', orderable: true, searchable: true, render:
                function(data, type, row)
                {
                    return "<strong>Temuan:</strong><br>"+
                        row.temuan+"<br><strong>Rekomendasi:</strong><br>"+
                        row.rekomendasi;
                }
            },
            {data: 'nilai_rekomendasi_idr', name: 'nilai_rekomendasi_idr', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return "Rp."+Number(row.rekomendasi_nilai_idr).toLocaleString("en-US", {minimumFractionDigits: 2})+"<br>"+
                    "<i class='ti ti-currency-dollar'></i>."+Number(row.rekomendasi_nilai_usd).toLocaleString("en-US", {minimumFractionDigits: 2})+"<br>"+
                    "<i class='ti ti-currency-euro'></i>."+Number(row.rekomendasi_nilai_euro).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },
            {data: 'nilai_unor_idr', name: 'nilai_unor_idr', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return "Rp."+Number(parseFloat(row.nilai_unor_idr)).toLocaleString("en-US", {minimumFractionDigits: 2})+"<br>"+
                    "<i class='ti ti-currency-dollar'></i>."+Number(parseFloat(row.nilai_unor_usd)).toLocaleString("en-US", {minimumFractionDigits: 2})+"<br>"+
                    "<i class='ti ti-currency-euro'></i>."+Number(parseFloat(row.nilai_unor_eu)).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },
            {data: 'id', name: 'id', width:"20px", sortable:false, render:
                function(data, type, row)
                {
                    return action_menu(row.id_rekomendasi);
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