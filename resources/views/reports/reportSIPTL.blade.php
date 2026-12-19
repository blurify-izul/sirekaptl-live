@extends('template.header')       
@section('content')    <!-- Page Content-->
<!-- Page-Title -->
<div class="row">
    <div class="col-sm-12">
        <div class="page-title-box">
            <div class="float-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">SIREKAPTL</a></li>
                    <li class="breadcrumb-item"><a href="#">Laporan</a></li>
                    <li class="breadcrumb-item active">SIPTL</li>
                </ol>
            </div>
        </div><!--end page-title-box-->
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
                                <th rowspan="3" class="text-center">No.</th>                               
                                <th rowspan="3" class="text-center">Tahun Pemeriksaan</th>                                
                                <th rowspan="3" class="text-center">Jumlah Rekomendasi</th>                                
                                <th colspan="6" class="text-center">Sudah Selesai</th>                                      
                                <th colspan="6" class="text-center">Belum Selesai</th>                               
                            </tr>
                            <tr>                                
                                <th colspan="2" class="bg-success text-center text-white">SS</th>         
                                <th colspan="2" class="bg-blue text-center text-white">TPTD</th>      
                                <th rowspan="2" class="text-center">Total SS</th>   
                                <th rowspan="2" class="text-center">%</th>  
                                <th colspan="2" class="bg-warning text-center text-white">BS</th>         
                                <th colspan="2" class="bg-danger text-center text-white">BT</th>      
                                <th rowspan="2" class="text-center">Total BS</th>   
                                <th rowspan="2" class="text-center">%</th>                               
                            </tr>
                            <tr>                                
                                <th class="bg-success text-center text-white">JML</th>         
                                <th class="bg-success text-center text-white">%</th>  
                                <th class="bg-blue text-center text-white">JML</th>         
                                <th class="bg-blue text-center text-white">%</th>                                                                
                                <th class="bg-warning text-center text-white">JML</th>         
                                <th class="bg-warning text-center text-white">%</th>  
                                <th class="bg-danger text-center text-white">JML</th>         
                                <th class="bg-danger text-center text-white">%</th>                                
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $dt)
                            <tr>
                                <td>
                                    {{$loop->index+1}}.
                                </td>
                                <td>
                                    {{$dt->tahun}}
                                </td>
                                <td>
                                    {{$dt->total_rekomendasi}}
                                </td>
                                <td class="text-end">
                                    {{$dt->total_ss}}
                                </td>
                                <td class="text-end">
                                    {{$dt->persen_ss}}%
                                </td>
                                <td class="text-end">
                                    {{$dt->total_tptd}}
                                </td>
                                <td class="text-end">
                                    {{$dt->persen_tptd}}%
                                </td>
                                <td class="text-end">
                                    {{$dt->total_selesai}}
                                </td>
                                <td class="text-end">
                                    {{$dt->persen_selesai}}%
                                </td>
                                <td class="text-end">
                                    {{$dt->total_bs}}
                                </td>
                                <td class="text-end">
                                    {{$dt->persen_bs}}%
                                </td>
                                <td class="text-end">
                                    {{$dt->total_bt}}
                                </td>
                                <td class="text-end">
                                    {{$dt->persen_bt}}%
                                </td>
                                <td class="text-end">
                                    {{$dt->total_belum_selesai}}
                                </td>
                                <td class="text-end">
                                    {{$dt->persen_belum_selesai}}%
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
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


$(document).ready(function() {
    var table = $('.data-table').DataTable({
        dom: 'Blfrtip',
        buttons: [{
            extend: "excelHtml5",
            text: "<i class='fa fa-file-excel'></i>&nbsp;Excel",
        }],
        "order":[[0, "asc"]],
        "pageLength": 100,
    });
});



</script>

<!-- end page content -->

@endsection