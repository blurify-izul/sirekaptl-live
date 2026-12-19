@extends('template.header')       
@section('content')    <!-- Page Content-->
<!-- Page-Title -->
<div class="row">
    <div class="col-sm-12">
        <div class="page-title-box">
            <div class="float-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">SIREKAP-TL</a>
                    </li><!--end nav-item-->
                    <li class="breadcrumb-item"><a href="#">Settings</a>
                    </li><!--end nav-item-->
                    <li class="breadcrumb-item active">Access Log</li>
                </ol>
            </div>
        </div><!--end page-title-box-->
    </div><!--end col-->
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <div class="col-12">
                    <div class="card">                    
                        <div class="card-body">
                            
                            <div class="col-lg-8">
                                <div class="row">

                                    <div class="col-lg-7">

                                       
                                        <form>
                                        <div class="mb-3 row">
                                            <label for="example-text-input" class="col-sm-4 col-form-label">Tgl. Entri (from/to)</label>
                                            <div class="col-sm-8">
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <input class="form-control" placeholder="Dari" type="date" id="start_date" name="start_date"> 
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <input class="form-control" placeholder="Hingga" type="date" id="end_date" name="end_date">  
                                                    </div>
                                                </div>                                            
                                            </div>
                                        </div> 
                                        

                                        <div class="mb-3 row">
                                            <div class="col-sm-5">
                                                <label for="audit_activity">Jenis aktivitas</label>
                                                <select id="audit_activity" class="form-select form-select-sm">
                                                    <option value="">Semua aktivitas</option>
                                                    <option value="crud">Tambah, ubah dan hapus</option>
                                                    <option value="add_data">Tambah data</option>
                                                    <option value="edit_data">Ubah data</option>
                                                    <option value="delete_data">Hapus data</option>
                                                </select>
                                            </div>
                                            <div class="col-sm-7 text-end align-self-end">
                                                <button class="btn btn-primary btn-sm" id="display_report" type="button"><i class="fa fa-filter"></i>&nbsp;Filter Data</button>
                                                <button class="btn btn-secondary btn-sm" id="clear_filter" type="reset"><i class="fa fa-trash-restore"></i>&nbsp;Hapus Filter</button>
                                            </div>
                                        </div>    
                                        </form>                                            
                                    </div>
                                </div>                                        

                            </div>
    
                        </div><!--end card-body-->
                    </div><!--end card-->
                </div> <!-- end col -->



                <div class="table-responsive-sm">
                    <table class="table mb-0 table-bordered data-table">
                        <thead class="thead-light">
                            <tr>
                                <th>No.</th><th>Waktu</th><th>Pengguna</th><th>Unit</th>
                                <th>Menu</th><th>Aktivitas</th><th>Referensi</th>
                                <th>Sebelum</th><th>Sesudah</th><th>Keterangan</th><th>Alamat IP</th>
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
$(function () {
    const table = $('.data-table').DataTable({
        processing: true, serverSide: true,
        ajax: {
            url: @json(route('accesslog.index')),
            data: function (d) {
                d.activity = $('#audit_activity').val();
                d.start_date = $('#start_date').val();
                d.end_date = $('#end_date').val();
            }
        },
        columns: [
            {data:'DT_RowIndex', searchable:false, orderable:false},
            {data:'log_time'}, {data:'user_name'}, {data:'unit_name'},
            {data:'menu_name'}, {data:'activity'}, {data:'reference_no'},
            {data:'before_value'}, {data:'after_value'}, {data:'description'}, {data:'ip_address'}
        ],
        columnDefs:[{targets:'_all',defaultContent:'—'}],
        order:[[1,'desc']], dom:'Blfrtip',
        buttons:[{extend:'excelHtml5',text:'Excel halaman ini',exportOptions:{
            format:{body: function(value) {
                const text = String(value ?? '');
                return /^[=+@-]/.test(text.trim()) ? "'" + text : text;
            }}
        }}],
        pageLength:10, lengthMenu:[10,25,50,100]
    });
    $('#audit_activity').on('change', function () { table.ajax.reload(); });
    $('#display_report').click(function () {
        const start = $('#start_date').val(), end = $('#end_date').val();
        if (start && end && end < start) {
            showNotif('warning','Tanggal akhir harus sama atau setelah tanggal awal.');
            return;
        }
        table.ajax.reload();
    });
    $('#clear_filter').click(function () {
        $('#start_date,#end_date,#audit_activity').val('');
        table.search('').ajax.reload();
    });
});
</script>
@endsection
