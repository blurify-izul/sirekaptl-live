@extends('template.header')
@section('content')
<div class="row"><div class="col-sm-12"><div class="page-title-box"><div class="float-end"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="#">SIREKAPTL</a></li><li class="breadcrumb-item active">PLOT REKOMENDASI SATKER</li></ol></div></div></div></div>
<div class="row"><div class="col-12"><ul class="nav nav-tabs">
    <li class="nav-item"><a class="nav-link available" href="{{url('/data-lhp')}}"><i class="ti ti-file"></i>&nbsp;Data LHP</a></li>
    <li class="nav-item"><a class="nav-link available" href="{{url('/data-temuan')}}"><i class="ti ti-search"></i>&nbsp;Data Temuan</a></li>
    <li class="nav-item"><a class="nav-link available" href="{{url('/data-rekomendasi')}}"><i class="ti ti-thumb-up"></i>&nbsp;Data Rekomendasi</a></li>
    <li class="nav-item"><a class="nav-link actives" href="#"><i class="ti ti-user-plus"></i>&nbsp;Plot Rekomendasi Satker</a></li>
</ul></div></div>
<div class="row"><div class="col-12"><div class="card">
    <div class="card-header" @if(session('user')->access_type !== "full") style="display:none" @endif><button type="button" class="btn btn-primary btn-sm add-new"><i class="ti ti-plus"></i> Add New</button></div>
    <div class="card-body"><div class="table-responsive-sm"><table class="table mb-0 table-bordered data-table"><thead class="thead-light"><tr><th>No</th><th>Nomor LHP</th><th>Tahun LHP</th><th>Reff IDT</th><th>Rekomendasi</th><th>ITJEN</th><th>UNOR</th><th>Satker</th><th>Kode Satker</th><th>IDR</th><th>USD</th><th>EURO</th><th>KRW</th><th>SS IDR</th><th></th></tr></thead></table></div></div>
</div></div></div>
<script src="{{ asset('assets') }}/plugins/datatables/media/js/jquery.dataTables.min.js"></script>
<script src="{{ asset('assets') }}/plugins/datatables/media/js/dataTables.buttons.min.js"></script>
<script src="{{ asset('assets') }}/js/jszip.min.js"></script>
<script src="{{ asset('assets') }}/plugins/datatables/media/js/buttons.html5.min.js"></script>
<script>
@if(session('user')->access_type !== "full")
function action_menu(id){return "<i class='las la-ellipsis-v font-24 text-muted disabled'></i>";}
@else
function action_menu(id){return "<div class='float-end'><div class='dropdown d-inline-block'><a class='dropdown-toggle' data-bs-toggle='dropdown' href='#' role='button'><i class='las la-ellipsis-v font-24 text-muted'></i></a><div class='dropdown-menu dropdown-menu-end'><a class='dropdown-item' href=\"javascript:editThis('"+id+"')\"><i class='ti ti-pencil'></i> Edit</a></div></div></div>";}
@endif
function editThis(id){popUp(site_url+"/plot-rekom-satker-form/"+id);}
$(function(){
    $('.data-table').DataTable({processing:true,serverSide:true,ajax:{url:"{{route('plot-rekom-satker.index')}}"},
        columns:[
            {data:'DT_RowIndex',name:'DT_RowIndex',orderable:false,searchable:false},
            {data:'nomor_lhp',name:'p.nomor_lhp'}, {data:'tahun',name:'l.tahun'},
            {data:'no_reff_idt',name:'p.no_reff_idt'}, {data:'rekomendasi',name:'r.rekomendasi'},
            {data:'nama_itjen',name:'i.nama'}, {data:'nama_unor',name:'u.nama'},
            {data:'nama_satker',name:'s.nama'}, {data:'kode_satker',name:'p.kode_satker'},
            {data:'nilai_rekomendasi_idr',name:'p.nilai_rekomendasi_idr',render:$.fn.dataTable.render.number('.',',',0)},
            {data:'nilai_rekomendasi_usd',name:'p.nilai_rekomendasi_usd',render:$.fn.dataTable.render.number('.',',',2)},
            {data:'nilai_rekomendasi_eu',name:'p.nilai_rekomendasi_eu',render:$.fn.dataTable.render.number('.',',',2)},
            {data:'nilai_rekomendasi_krw',name:'p.nilai_rekomendasi_krw',render:$.fn.dataTable.render.number('.',',',2)},
            {data:'nilai_ss_idr',name:'p.nilai_ss_idr',render:$.fn.dataTable.render.number('.',',',0)},
            {data:'id',name:'p.id',orderable:false,searchable:false,render:function(data,type,row){return action_menu(row.id);}}
        ],dom:'Blfrtip',buttons:[{extend:'excelHtml5',text:"<i class='fa fa-file-excel'></i>&nbsp;Excel"}],order:[[0,'asc']],pageLength:10,lengthMenu:[[10,100,200,-1],[10,100,200,'Semua']]});
    $.fn.dataTable.ext.errMode='none';$('.add-new').click(function(){popUp(site_url+"/plot-rekom-satker-form");});
});
</script>
@endsection
