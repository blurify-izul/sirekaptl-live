@extends('template.header')       
@section('content')    <!-- Page Content-->
<!-- Page-Title -->
<div class="row">
    <div class="col-sm-12">
        <div class="page-title-box">
            <div class="float-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">SIREKAPTL</a></li><!--end nav-item-->
                    <li class="breadcrumb-item"><a href="#">TINDAK LANJUT LHP</a></li>
                    <li class="breadcrumb-item active">VERIFIKATOR</li>
                </ol>
            </div>
        </div><!--end page-title-box-->
    </div><!--end col-->
</div>

@if((int) session('user')->user_level === 1)
<div class="row">
    <div class="col-12">
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/permohonan')}}"><i class="ti ti-list"></i>&nbsp;Permohonan</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/approval')}}"><i class="ti ti-list"></i>&nbsp;Approval</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/validator')}}"><i class="ti ti-list"></i>&nbsp;Validator</a>
            </li>
            <li class="nav-item">
                <a class="nav-link actives" href="#"><i class="ti ti-list"></i>&nbsp;Verifikator</a>
            </li>
        </ul>       
    </div><!--end col-->
</div>
@endif

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive-sm">
                    <table class="table mb-0 table-bordered data-table">
                        <thead class="thead-light">
                            <tr>                                
                                <th rowspan="2">Satker</th>                 
                                <th rowspan="2">Unor</th>                
                                <th rowspan="2">Judul Temuan</th>                 
                                <th rowspan="2">Tgl Submit</th>       
                                <th colspan="2" class="text-center">Laporan Hasil Pemeriksaan</th>                                
                                <th rowspan="2">Jenis LHP / Temuan</th>               
                                <th rowspan="2">TL Baru</th>
                                <th rowspan="2">Validasi UKI</th>   
                                <th colspan="3" class="text-center">Nilai Baru</th>
                                <th colspan="3" class="text-center">Nilai TL Baru</th>   
                                <th colspan="3" class="text-center">Nilai Total TL</th>   
                                <th rowspan="2">Status TL</th>   
                                <th rowspan="2">Sifat Rekomendasi</th>    
                                <th rowspan="2">Flagging</th>        
                                <th rowspan="2"></th>                           
                            </tr>
                            <tr>
                                <th class="text-nowrap">Nomor LHP</th>  
                                <th class="text-nowrap">Reff. LHP / IDT</th>  
                                <th>IDR</th>                         
                                <th>USD</th>                         
                                <th>EURO</th>
                                <th>IDR</th>                         
                                <th>USD</th>                         
                                <th>EURO</th>
                                <th>IDR</th>                         
                                <th>USD</th>                         
                                <th>EURO</th>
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
        "<a class='dropdown-item' href=\"javascript:editThis('"+id+"')\"><i class='ti ti-checkbox'></i> Update &amp; Verifikasi</a>"+
        "</div>"+
        "</div>"+
        "</div>";

    return action_menu;
}
@endif

function editThis(id)
{
    popUp(site_url+"/verifikator-form/"+id);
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
            "url" : "{{ route('verifikator.index') }}",
        },        
        columns: [
            
        {data: 'permohonan.satker.nama', name: 'permohonan.satker.nama', orderable: true, searchable: true, render:
                function (data, type, row)
                {
                    return row.permohonan.satker.nama+"<br><i class='fa fa-map-marker-alt'></i> "+row.permohonan.satker.lokasi.nama+"";
                }
            },
            {data: 'permohonan.satker.unor.singkatan', name: 'permohonan.satker.unor.singkatan', orderable: true, searchable: true },
            {data: 'permohonan.judul_temuan_besar', name: 'permohonan.judul_temuan_besar', orderable: true, searchable: true},
            {data: 'tanggal_submit', name: 'tanggal_submit', orderable: true, searchable: true, render:
                function (data, type, row)
                {
                    if(parseInt(row.tanggal_submit) > 0)
                    {
                        return moment(row.tanggal_submit).format('DD/MM/YY H:mm');
                    }
                    else{
                        return " ";
                    }
                }
            },
            {data: 'permohonan.nomor_lhp', name: 'permohonan.nomor_lhp', orderable: true, searchable: true },
            {data: 'permohonan.no_reff_lhp', name: 'permohonan.no_reff_lhp', orderable: true, searchable: true, render:
                function (data, type, row)
                {
                    return row.permohonan.no_reff_lhp+" / "+row.permohonan.no_reff_idt;
                }
            },
            {data: 'permohonan.jenis_lhp.nama', name: 'permohonan.jenis_lhp.nama', orderable: true, searchable: true, render:
                function (data, type, row)
                {
                    return row.permohonan.jenis_lhp.nama+" / "+row.permohonan.jenis_temuan.nama;
                }
            },
            {data: 'tl_baru_itjen', name: 'tl_baru_itjen', orderable: true, searchable: true },
            {data: 'tl_baru_validasi_uki', name: 'tl_baru_validasi_uki', orderable: true, searchable: true },
            {data: 'nilai_baru_itjen_idr', name: 'nilai_baru_itjen_idr', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.nilai_baru_itjen_idr).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },   
            {data: 'nilai_baru_itjen_usd', name: 'nilai_baru_itjen_usd', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.nilai_baru_itjen_usd).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },   
            {data: 'nilai_baru_itjen_eu', name: 'nilai_baru_itjen_eu', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.nilai_baru_itjen_eu).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },  
            {data: 'nilai_tl_baru_validasi_uki_idr', name: 'nilai_tl_baru_validasi_uki_idr', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.nilai_tl_baru_validasi_uki_idr).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },   
            {data: 'nilai_tl_baru_validasi_uki_usd', name: 'nilai_tl_baru_validasi_uki_usd', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.nilai_tl_baru_validasi_uki_usd).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },   
            {data: 'nilai_tl_baru_validasi_uki_eu', name: 'nilai_tl_baru_validasi_uki_eu', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.nilai_tl_baru_validasi_uki_eu).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },  

            {data: 'nilai_total_tl_idr', name: 'nilai_total_tl_idr', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.nilai_total_tl_idr).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },   
            {data: 'nilai_total_tl_usd', name: 'nilai_total_tl_usd', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.nilai_total_tl_usd).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },   
            {data: 'nilai_total_tl_eu', name: 'nilai_total_tl_eu', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.nilai_total_tl_eu).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },  
            
            {data: 'status_tl.kode', name: 'status_tl.kode', orderable: true, searchable: true },
            {data: 'sifat_rekomendasi', name: 'sifat_rekomendasi', orderable: true, searchable: true },
            {data: 'workflow_status', name: 'workflow_status', orderable: true, searchable: true, className:'text-center', render:
                function (data, type, row)
                {
                    return getFlagStatus(row.workflow_status);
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