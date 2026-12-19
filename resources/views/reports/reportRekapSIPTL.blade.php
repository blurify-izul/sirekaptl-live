@extends('template.headerblank2')       
@section('content')    <!-- Page Content-->
<style>
    .report-table {
        border-left: solid 1px #ccc !important;
    }
    .report-table tr td{
        font-size: 16px !important;
    }
    .report-table .theadLight th {
        color: #303e67;
        background-color: #a5b3c4;
        border-color: #e9ecf5;
    }

    .report-table .tfootLight tr td {
        color: #303e67;
        background-color: #a5b3c4;
        border-color: #e9ecf5;
        font-weight: bold;
    }
</style>
<script src="{{asset('assets')}}/plugins/apexcharts/apexcharts.min.js"></script>
<script src="{{asset('assets')}}/plugins/apexcharts/irregular-data-series.js"></script>
<script src="{{asset('assets')}}/plugins/apexcharts/ohlc.js"></script>
<div class="page-content-tab page-content-popup">

    <div class="container-fluid">
       

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="page-title text-small">Laporan Rekapitulasi SIPTL</h5>
                    </div><!--end card-header-->
                    <div class="card-body">
                        <div class="col-lg-12">                        
                            <div class="table-responsive-sm">
                                <table class="table table-bordered mb-0 table-bordered font-16 report-table">
                                    <thead class="theadLight">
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
                                        @php
                                            $total_rekomendasi = 0;
                                            $total_ss = 0;
                                            $total_tptd = 0;
                                            $total_selesai = 0;
                                            $total_bs = 0;
                                            $total_bt = 0;
                                            $total_belum_selesai = 0;
                                        @endphp
                                        @foreach($data as $dt)
                                        @php
                                            $total_rekomendasi = $total_rekomendasi + $dt->total_rekomendasi;
                                            $total_ss = $total_ss + $dt->total_ss;
                                            $total_tptd = $total_tptd + $dt->total_tptd;
                                            $total_selesai = $total_selesai + $dt->total_selesai;
                                            $total_bs = $total_bs + $dt->total_bs;
                                            $total_bt = $total_bt + $dt->total_bt;
                                            $total_belum_selesai = $total_belum_selesai +  $dt->total_belum_selesai;
                                        @endphp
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
                                                {{number_format($dt->persen_ss, 2, ".", ",")}}%
                                            </td>
                                            <td class="text-end">
                                                {{$dt->total_tptd}}
                                            </td>
                                            <td class="text-end">
                                                {{number_format($dt->persen_tptd, 2, ".", ",")}}%
                                            </td>
                                            <td class="text-end">
                                                {{$dt->total_selesai}}
                                            </td>
                                            <td class="text-end">
                                                {{number_format($dt->persen_selesai, 2, ".", ",")}}%
                                            </td>
                                            <td class="text-end">
                                                {{$dt->total_bs}}
                                            </td>
                                            <td class="text-end">
                                                {{number_format($dt->persen_bs, 2, ".", ",")}}%
                                            </td>
                                            <td class="text-end">
                                                {{$dt->total_bt}}
                                            </td>
                                            <td class="text-end">
                                                {{number_format($dt->persen_bt, 2, ".", ",")}}%
                                            </td>
                                            <td class="text-end">
                                                {{$dt->total_belum_selesai}}
                                            </td>
                                            <td class="text-end">
                                                {{number_format($dt->persen_belum_selesai, 2, ".", ",")}}%
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="tfootLight">
                                        <tr>
                                            <td colspan="2">TOTAL</td>
                                            <td>
                                                {{$total_rekomendasi}}
                                            </td>
                                            <td class="text-end">
                                                {{$total_ss}}
                                            </td>
                                            <td class="text-end">
                                                {{number_format(($total_ss / $total_rekomendasi) * 100, 2, ".", ",")}}%
                                            </td>
                                            <td class="text-end">
                                                {{$total_tptd}}
                                            </td>
                                            <td class="text-end">
                                                {{number_format(($total_tptd / $total_rekomendasi) * 100, 2, ".", ",")}}%
                                            </td>
                                            <td class="text-end">
                                                {{$total_selesai}}
                                            </td>
                                            <td class="text-end">
                                                {{number_format(($total_selesai / $total_rekomendasi) * 100, 2, ".", ",")}}%
                                            </td>
                                            <td class="text-end">
                                                {{$total_bs}}
                                            </td>
                                            <td class="text-end">
                                                {{number_format(($total_bs / $total_rekomendasi) * 100, 2, ".", ",")}}%
                                            </td>
                                            <td class="text-end">
                                                {{$total_bt}}
                                            </td>
                                            <td class="text-end">
                                                {{number_format(($total_bt / $total_rekomendasi) * 100, 2, ".", ",")}}%
                                            </td>
                                            <td class="text-end">
                                                {{$total_belum_selesai}}
                                            </td>
                                            <td class="text-end">
                                                {{number_format(($total_belum_selesai / $total_rekomendasi) * 100, 2, ".", ",")}}%
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table><!--end /table-->
            
                                
                            </div><!--end /tableresponsive-->
                        </div>                        
                    </div><!--end card -body-->
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="page-title text-small">Pie Chart</h5>
                    </div><!--end card-header-->
                    <div class="card-body">
                        <div class="row">          
                            @foreach($data as $dt)
                            <div class="col-lg-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="page-title text-small">Tahun Pemeriksaan {{$dt->tahun}}</h5>
                                    </div> 
                                </div>
                                <div class="card-body">
                                <div id="apex_pie{{$loop->index+1}}" class="apex-charts"></div>
                                <script>
                                    var options = {
                                        chart: {
                                            height: 320,
                                            type: 'pie',
                                        }, 
                                        stroke: {
                                        show: true,
                                        width: 2,
                                        colors: ['transparent']
                                        },
                                        series: [{{$dt->total_ss}}, {{$dt->total_tptd}}, {{$dt->total_bs}}, {{$dt->total_bt}}],
                                        labels: ["Sudah Sesuai", "Tidak Dapat Ditindaklanjuti", "Belum Sesuai", "Belum Ditindaklanjuti"],
                                        colors: ["#72aa08","#0002ff","#ffca00","#ff3d00"],
                                        legend: {
                                            show: true,
                                            position: 'bottom',
                                            horizontalAlign: 'center',
                                            verticalAlign: 'middle',
                                            floating: false,
                                            fontSize: '14px',
                                            offsetX: 0,
                                            offsetY: 6
                                        },
                                        responsive: [{
                                            breakpoint: 600,
                                            options: {
                                                chart: {
                                                    height: 240
                                                },
                                                legend: {
                                                    show: false
                                                },
                                            }
                                        }]
                                    }
                                    
                                    new ApexCharts(document.querySelector("#apex_pie{{$loop->index+1}}"),options).render();
                                </script>
                                </div>
                            </div>
                            @endforeach

                        </div>
                                                
                    </div><!--end card -body-->
                </div>
            </div> 

        </div> <!-- end row -->
    
    </div><!-- container -->

   
</div>


<!-- end page content -->

@endsection