@extends('template.header')
@section('content')
<div class="row"><div class="col-sm-12"><div class="page-title-box"><div class="float-end"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="#">SIREKAPTL</a></li><li class="breadcrumb-item active">DATA REKOMENDASI</li></ol></div></div></div></div>
<div class="row"><div class="col-12"><ul class="nav nav-tabs">
    <li class="nav-item"><a class="nav-link available" href="{{url('/data-lhp')}}"><i class="ti ti-file"></i>&nbsp;Data LHP</a></li>
    <li class="nav-item"><a class="nav-link available" href="{{url('/data-temuan')}}"><i class="ti ti-search"></i>&nbsp;Data Temuan</a></li>
    <li class="nav-item"><a class="nav-link actives" href="#"><i class="ti ti-thumb-up"></i>&nbsp;Data Rekomendasi</a></li>
    <li class="nav-item"><a class="nav-link available" href="{{url('/plot-rekom-satker')}}"><i class="ti ti-user-plus"></i>&nbsp;Plot Rekomendasi Satker</a></li>
</ul></div></div>
<div class="row"><div class="col-12"><div class="card">
    <div class="card-header" @if(session('user')->access_type !== "full") style="display:none" @endif><button type="button" class="btn btn-primary btn-sm add-new"><i class="ti ti-plus"></i> Add New</button></div>
    <div class="card-body"><div class="table-responsive-sm"><table class="table mb-0 table-bordered data-table"><thead class="thead-light"><tr><th>No</th><th>Nomor LHP</th><th>Tahun LHP</th><th>Reff LHP</th><th>Reff IDT</th><th>Temuan</th><th>Rekomendasi</th><th>Rekom IDR</th><th>Rekom USD</th><th>Rekom EURO</th><th>Rekom KRW</th><th>SS IDR</th><th>SS USD</th><th>SS EURO</th><th>SS KRW</th><th></th></tr></thead></table></div></div>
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
function editThis(id){popUp(site_url+"/data-rekomendasi-form/"+id);}
$(function(){
    $('.data-table').DataTable({processing:true,serverSide:true,ajax:{url:"{{route('data-rekomendasi.index')}}"},
        columns:[
            {data:'DT_RowIndex',name:'DT_RowIndex',orderable:false,searchable:false},
            {data:'nomor_lhp',name:'l.nomor_lhp'}, {data:'tahun',name:'l.tahun'},
            {data:'no_reff_lhp',name:'r.no_reff_lhp'}, {data:'no_reff_idt',name:'r.no_reff_idt'},
            {data:'temuan',name:'t.temuan'}, {data:'rekomendasi',name:'r.rekomendasi'},
            {data:'rekomendasi_nilai_idr',name:'r.rekomendasi_nilai_idr',render:$.fn.dataTable.render.number('.',',',0)},
            {data:'rekomendasi_nilai_usd',name:'r.rekomendasi_nilai_usd',render:$.fn.dataTable.render.number('.',',',2)},
            {data:'rekomendasi_nilai_euro',name:'r.rekomendasi_nilai_euro',render:$.fn.dataTable.render.number('.',',',2)},
            {data:'rekomendasi_nilai_krw',name:'r.rekomendasi_nilai_krw',render:$.fn.dataTable.render.number('.',',',2)},
            {data:'nilai_ss_idr',name:'r.nilai_ss_idr',render:$.fn.dataTable.render.number('.',',',0)},
            {data:'nilai_ss_usd',name:'r.nilai_ss_usd',render:$.fn.dataTable.render.number('.',',',2)},
            {data:'nilai_ss_eu',name:'r.nilai_ss_eu',render:$.fn.dataTable.render.number('.',',',2)},
            {data:'nilai_ss_krw',name:'r.nilai_ss_krw',render:$.fn.dataTable.render.number('.',',',2)},
            {data:'id',name:'r.id',orderable:false,searchable:false,render:function(data,type,row){return action_menu(row.id);}}
        ],dom:'Blfrtip',buttons:[{extend:'excelHtml5',text:"<i class='fa fa-file-excel'></i>&nbsp;Excel"}],order:[[0,'asc']],pageLength:10,lengthMenu:[[10,100,200,-1],[10,100,200,'Semua']]});
    $.fn.dataTable.ext.errMode='none';$('.add-new').click(function(){popUp(site_url+"/data-rekomendasi-form");});
});
</script>
@endsection
