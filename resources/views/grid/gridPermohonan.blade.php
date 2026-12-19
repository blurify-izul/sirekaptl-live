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
                    <li class="breadcrumb-item active">PERMOHONAN</li>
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
                <a class="nav-link actives" href="3"><i class="ti ti-list"></i>&nbsp;Permohonan</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/approval')}}"><i class="ti ti-list"></i>&nbsp;Approval</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/validator')}}"><i class="ti ti-list"></i>&nbsp;Validator</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/verifikator')}}"><i class="ti ti-list"></i>&nbsp;Verifikator</a>
            </li>
        </ul>        
    </div><!--end col-->
</div>
@endif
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
                                <th rowspan="2">Satker</th>                 
                                <th rowspan="2">Unor</th>                
                                <th rowspan="2">Judul Temuan</th>                 
                                <th rowspan="2">Tgl Pengisian</th>       
                                <th colspan="2" class="text-center">Laporan Hasil Pemeriksaan</th>                                
                                <th rowspan="2">Jenis LHP / Temuan</th>               
                                <th rowspan="2">Satker Lama</th>                     
                                <th rowspan="2">Tahun LHP IPS / LHP</th>         
                                <th colspan="3" class="text-center">Nilai Rekomendasi</th>
                                <th rowspan="2">Flagging</th>            
                                <th rowspan="2"></th>
                            </tr>
                            <tr>
                                <th class="text-nowrap">Nomor LHP</th>  
                                <th class="text-nowrap">Reff. LHP / IDT</th>  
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
    popUp(site_url+"/permohonan-form/"+id);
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
            "url" : "{{ route('permohonan.index') }}",
        },        
        columns: [
            {data: 'satker.nama', name: 'satker.nama', orderable: true, searchable: true, render:
                function (data, type, row)
                {
                    return row.satker.nama+"<br><i class='fa fa-map-marker-alt'></i> "+row.satker.lokasi.nama+"";
                }
            },
            {data: 'satker.unor.singkatan', name: 'satker.unor.singkatan', orderable: true, searchable: true },
            {data: 'judul_temuan_besar', name: 'judul_temuan_besar', orderable: true, searchable: true},
            {data: 'tanggal_permohonan', name: 'tanggal_permohonan', orderable: true, searchable: true, render:
                function (data, type, row)
                {
                    if(parseInt(row.tanggal_permohonan) > 0)
                    {
                        return moment(row.tanggal_permohonan).format('DD/MM/YY');
                    }
                    else{
                        return " ";
                    }
                }
            },
            {data: 'nomor_lhp', name: 'nomor_lhp', orderable: true, searchable: true },
            {data: 'no_reff_lhp', name: 'no_reff_lhp', orderable: true, searchable: true, render:
                function (data, type, row)
                {
                    return row.no_reff_lhp+" / "+row.no_reff_idt;
                }
            },
            {data: 'jenis_lhp.nama', name: 'jenis_lhp.nama', orderable: true, searchable: true, render:
                function (data, type, row)
                {
                    return row.jenis_lhp.nama+" / "+row.jenis_temuan.nama;
                }
            },
            {data: 'satker_lama', name: 'satker_lama', orderable: true, searchable: true },
            {data: 'tahun_lhp_ips', name: 'tahun_lhp_ips', orderable: true, searchable: true, render:
                function (data, type, row)
                {
                    return row.tahun_lhp_ips+" / "+row.tahun_lhp;
                }
            },
            {data: 'nilai_rekomendasi_idr', name: 'nilai_rekomendasi_idr', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.nilai_rekomendasi_idr).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },   
            {data: 'nilai_rekomendasi_usd', name: 'nilai_rekomendasi_usd', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.nilai_rekomendasi_usd).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },   
            {data: 'nilai_rekomendasi_eu', name: 'nilai_rekomendasi_eu', orderable: true, searchable: true, className:'text-end', render:
                function (data, type, row)
                {
                    return Number(row.nilai_rekomendasi_eu).toLocaleString("en-US", {minimumFractionDigits: 2});
                }
            },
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
    $('.add-new').click(function(){
        popUp(site_url+"/permohonan-form");
    });
});



</script>

<!-- end page content -->

@endsection