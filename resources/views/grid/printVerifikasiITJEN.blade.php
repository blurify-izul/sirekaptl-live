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
                    <li class="breadcrumb-item"><a href="#">Permohonan ITJEN</a></li><!--end nav-item-->
                    <li class="breadcrumb-item active">TL Sudah Verifikasi (Print)</li>
                </ol>
            </div>
        </div><!--end page-title-box-->
    </div><!--end col-->
</div>

<div class="row">
    <div class="col-12">
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/proses-verifikasi-itjen')}}"><i class="ti ti-table"></i>&nbsp;Permohonan Verifikasi ITJEN</a>
            </li>
            <li class="nav-item">
                <a class="nav-link actives" href="#"><i class="ti ti-table"></i>&nbsp;TL Sudah Verifikasi (Print)</a>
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
                                <th>Nomor LHP</th>                                
                                <th>Judul LHP</th>                                
                                <th>Temuan &amp; Rekomendasi</th>                                                                
                                <th>Satker / Unor</th>                                                    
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
function action_menu(id, file)
{
    var action_menu = "<div class='float-end'>"+                                   
        "<div class='dropdown d-inline-block'>"+ 
        "<a class='dropdown-toggle' id='dLabel1' data-bs-toggle='dropdown' href='#' role='button' aria-haspopup='false' aria-expanded='false'>"+
        "<i class='las la-ellipsis-v font-24 text-muted'></i>"+ 
        "</a>"+
        "<div class='dropdown-menu dropdown-menu-end' aria-labelledby='dLabel1'>"+ 
        "<a class='dropdown-item' href=\"javascript:download('"+file+"')\"><i class='ti ti-download'></i> Download Surat</a>"+
        "<a class='dropdown-item' href=\"javascript:permohonanItjen('"+id+"')\"><i class='ti ti-checkbox'></i> Proses Verifikasi</a>"+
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


function permohonanItjen(id)
{
    popUp(site_url+"/proses-verifikasi-itjen-form/"+id);
}

function download(file)
{
    window.open("{{ asset('assets') }}/upload_file/"+file);
}

let assets_url = "{{ asset('assets') }}";
$(document).ready(function() {
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            "url" : "{{ route('print-verifikasi-itjen.index') }}",
        },        
        columns: [
            
            {data: 'lhp.nomor_lhp', name: 'lhp.nomor_lhp', orderable: true, searchable: true, render:
                function(data, type, row)
                {
                    return "<strong>Nomor LHP:</strong><br>"+row.lhp.nomor_lhp+"<br><strong>Nomor Reff. IDT:</strong><br>"+
                        row.rekomendasi_satker.rekomendasi.no_reff_idt+"<br><strong>Nomor Reff. LHP:</strong><br>"+
                        row.rekomendasi_satker.rekomendasi.no_reff_lhp;
                }
            },
            {data: 'lhp.description', name: 'lhp.description', orderable: true, searchable: true },
            {data: 'rekomendasi_satker.rekomendasi.temuan.temuan', name: 'rekomendasi_satker.rekomendasi.temuan.temuan', orderable: true, searchable: true, render:
                function(data, type, row)
                {
                    return "<strong>Temuan:</strong><br>"+
                        row.rekomendasi_satker.rekomendasi.temuan.temuan+"<br><strong>Rekomendasi:</strong><br>"+
                        row.rekomendasi_satker.rekomendasi.rekomendasi;
                }
            },
            {data: 'rekomendasi_satker.satker.nama', name: 'rekomendasi_satker.satker.nama', orderable: true, searchable: true, render:
                function (data, type, row)
                {
                    return "<strong>Satker:</strong><br>"+row.rekomendasi_satker.satker.kode+" - "+row.rekomendasi_satker.satker.nama+"<br/><strong>UNOR:</strong><br>"+row.rekomendasi_satker.satker.unor.nama;
                    //return "";
                }
            },
            {data: 'id', name: 'id', width:"20px", sortable:false, render:
                function(data, type, row)
                {
                    return action_menu(row.id, row.file_permohonan_itjen);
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