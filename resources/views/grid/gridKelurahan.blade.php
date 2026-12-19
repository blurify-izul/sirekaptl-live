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
                    <li class="breadcrumb-item active">Wilayah / Kelurahan</li>
                </ol>
            </div>
        </div><!--end page-title-box-->
    </div><!--end col-->
</div>

<div class="row">
    <div class="col-12">
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/wilayah-provinsi')}}"><i class="ti ti-map-2"></i>&nbsp;Provinsi</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/wilayah-kota')}}"><i class="ti ti-map-2"></i>&nbsp;Kota &amp; Kabupaten</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/wilayah-kecamatan')}}"><i class="ti ti-map-2"></i>&nbsp;Kecamatan</a>
            </li>
            <li class="nav-item">
                <a class="nav-link actives" href="#"><i class="ti ti-map-2"></i>&nbsp;Kelurahan</a>
            </li>
        </ul>        
    </div><!--end col-->
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="col-lg-12 col-12 mb-2 mt-2 mb-2">
                    <div class="row">
                        <div class="col-lg-4 col-4 mb-2 mt-2 mb-lg-0">
                            <label class="form-label">Provinsi: *</label>
                            <select class="form-select m-0 auto-select-wilayah form-select-sm" id="provinsi" name="provinsi" data-next="kota">
                                <option value="">Provinsi *</option>
                                @php
                                    $provinsi = App\Entity\Wilayah::getAllWilayah("provinsi");   
                                @endphp
                                @foreach($provinsi as $item)
                                    <option value="{{$item->kode_wilayah}}" @if(!empty($edit) && substr($edit->kode_wilayah, 0, 2) == $item->kode_wilayah) selected @endif>{{$item->nama}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-4 col-4 mb-2 mt-2 mb-lg-0">
                            <label class="form-label">Kota: *</label>
                            <select class="form-select form-select-sm m-0 auto-select-wilayah" id="kota" name="kota" data-next="kecamatan">
                                <option value="">Kota/Kab *</option>                                                                               
                            </select>
                        </div>

                        <div class="col-lg-4 col-4 mb-2 mt-2 mb-lg-0">
                            <label class="form-label">Kecamatan: *</label>
                            <select class="form-select form-select-sm m-0" id="kecamatan" name="kecamatan">
                                <option value="">Kecamatan *</option>                                                                               
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="table-responsive-sm">
                    <table class="table mb-0 table-bordered data-table">
                        <thead class="thead-light">
                            <tr>                                
                                <th>Kode Provinsi</th>                 
                                <th>Nama Provinsi</th>                                
                                <th>Kode Kota</th>                 
                                <th>Nama Kota</th>                             
                                <th>Kode Kecamatan</th>                 
                                <th>Nama Kecamatan</th>                           
                                <th>Kode Kelurahan</th>                 
                                <th>Nama Kelurahan</th>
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
    $('.auto-select-wilayah').change(function(){
        loadWilayahSub($(this).val(), $(this).data('next'));
    });

    $('#kecamatan').change(function(){
        $('.data-table').DataTable().ajax.reload();
    });


    
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            "url" : "{{ route('wilayah-kelurahan.index') }}",
            "data": function (d) {
                    d.kecamatan = window.parent.$("#kecamatan").val(); 
            }
        },        
        columns: [            
            {data: 'kode_provinsi', name: 'kode_provinsi', orderable: true, searchable: true},
            {data: 'nama_provinsi', name: 'nama_provinsi', orderable: true, searchable: true},
            {data: 'kode_kota', name: 'kode_kota', orderable: true, searchable: true},
            {data: 'nama_kota', name: 'nama_kota', orderable: true, searchable: true},
            {data: 'kode_kecamatan', name: 'kode_kecamatan', orderable: true, searchable: true},
            {data: 'nama_kecamatan', name: 'nama_kecamatan', orderable: true, searchable: true},
            {data: 'kode_kelurahan', name: 'kode_kelurahan', orderable: true, searchable: true},
            {data: 'nama_kelurahan', name: 'nama_kelurahan', orderable: true, searchable: true}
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

    $('.add-new').click(function(){
        popUp(site_url+"/lembaga-form");
    });
});



</script>

<!-- end page content -->

@endsection