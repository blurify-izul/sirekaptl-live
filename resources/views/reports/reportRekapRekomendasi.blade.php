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
<div class="page-content-tab page-content-popup">

    <div class="container-fluid">
       

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="page-title text-small">Laporan Rekapitulasi Rekomendasi</h5>
                    </div><!--end card-header-->
                    <div class="card-body">
                        <div class="row">      
                            <div class="col-lg-12 col-12 mb-2">
                            <div class="form-group">
                                <div class="row">

                                    <div class="col-lg-2 col-2 mb-2 mt-2 mb-lg-0">
                                        <input type="number" min="0" step="0.01" class="form-control" value="@if(isset($nilaiDari)){{$nilaiDari}}@endif" name="nilai_dari" id="nilai_dari" placeholder="Nilai Dari">
                                    </div>

                                    <div class="col-lg-2 col-2 mb-2 mt-2 mb-lg-0">
                                        <input type="number" min="0" step="0.01" class="form-control" value="@if(isset($nilaiHingga)){{$nilaiHingga}}@endif" name="nilai_hingga" id="nilai_hingga" placeholder="Nilai Hingga">
                                    </div>

                                    <div class="col-lg-2 col-2 mb-2 mt-2 mb-lg-0">
                                        <button class="btn btn-primary btn-sm" type="button" onclick="filterNilai()"><i class="fa fa-search"></i>&nbsp;Tampilkan</button>
                                    </div>
                                    <script>
                                        function filterNilai()
                                        {
                                            const from = document.getElementById('nilai_dari');
                                            const to = document.getElementById('nilai_hingga');
                                            to.setCustomValidity('');
                                            if (!from.reportValidity()) return;
                                            if (from.value && to.value && from.valueAsNumber > to.valueAsNumber) {
                                                to.setCustomValidity('Nilai hingga harus sama atau lebih besar dari nilai awal.');
                                            }
                                            if (!to.reportValidity()) return;
                                            const target = new URL("{{ url('/report-rekap-rekomendasi') }}");
                                            if (from.value) target.searchParams.set('nilai_dari', from.value);
                                            if (to.value) target.searchParams.set('nilai_hingga', to.value);
                                            window.location.assign(target.href);
                                        }
                                    </script>
                                    

                                </div>
                            </div> 
                            
                        </div>                     
                            <div class="col-lg-8">   
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">Data Berdasarkan Status</h4>
                                    </div><!--end card-header-->
                                    <div class="card-body">
                                        <div class="table-responsive-sm">
                                            <table class="table table-bordered mb-0 table-bordered font-16 report-table">
                                                <thead class="theadLight">
                                                    <tr> 
                                                        <th rowspan="2" class="text-center">No.</th>                               
                                                        <th rowspan="2" class="text-center">Status</th>                                
                                                        <th colspan="2" class="text-center">Rekomendasi</th>                                
                                                        <th colspan="4" class="text-center">Nilai Rekomendasi</th>                           
                                                    </tr>
                                                    <tr>                                
                                                        <th class="text-center">JML</th>  
                                                        <th class="text-center">%</th>
                                                        <th class="text-center">IDR</th>
                                                        <th class="text-center">USD</th>
                                                        <th class="text-center">EURO</th>                          
                                                        <th class="text-center">KRW</th>                          
                                                    </tr>
                                                </thead>
                                                @php                                    
                                                $totalPersen = 0;
                                                $totalIDR = 0;
                                                $totalUSD = 0;
                                                $totalEU = 0;  
                                                $totalKRW = 0;  
                                                $jumlah = 0; 
                                                $persen = 0;  
                                                @endphp
                                                <tbody>
                                                    @foreach($data as $dt)
                                                    @php
                                                     $totalIDR = $totalIDR + $dt->nilai_rekomendasi_idr;
                                                     $totalUSD = $totalUSD + $dt->nilai_rekomendasi_usd;
                                                     $totalEU = $totalEU + $dt->nilai_rekomendasi_eu;
                                                     $totalKRW = $totalKRW + $dt->nilai_rekomendasi_krw;
                                                     $jumlah = $jumlah + $dt->total;
                                                     $persen = $persen + $dt->persen;
                                                    @endphp
                                                    <tr>
                                                        <td>
                                                            {{$loop->index+1}}.
                                                        </td>
                                                        <td>
                                                            {{$dt->kode}}
                                                        </td>
                                                        <td class="text-end">
                                                            {{$dt->total}}
                                                        </td>
                                                        <td class="text-end">
                                                            {{number_format($dt->persen,2,".", ",")}}%
                                                        </td>
                                                        <td class="text-end">
                                                            {{number_format($dt->nilai_rekomendasi_idr, 2, ".", ",")}}
                                                        </td>
                                                        <td class="text-end">
                                                            {{number_format($dt->nilai_rekomendasi_usd, 2, ".", ",")}}
                                                        </td>
                                                        <td class="text-end">
                                                            {{number_format($dt->nilai_rekomendasi_eu, 2, ".", ",")}}
                                                        </td>
                                                        <td class="text-end">
                                                            {{number_format($dt->nilai_rekomendasi_krw, 2, ".", ",")}}
                                                        </td>
                                                        
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                                <tfoot class="tfootLight">
                                                    <tr>
                                                        <td class="text-center">
                                                            &nbsp;
                                                        </td>
                                                        <td class="text-center">
                                                            &nbsp;
                                                        </td>
                                                        <td class="text-end">
                                                            {{$jumlah}}
                                                        </td>
                                                        <td class="text-end">
                                                            {{number_format($persen,2,".", ",")}}%
                                                        </td>
                                                        <td class="text-end">
                                                            {{number_format($totalIDR, 2, ".", ",")}}
                                                        </td>
                                                        <td class="text-end">
                                                            {{number_format($totalUSD, 2, ".", ",")}}
                                                        </td>
                                                        <td class="text-end">
                                                            {{number_format($totalEU, 2, ".", ",")}}
                                                        </td>
                                                        <td class="text-end">
                                                            {{number_format($totalKRW, 2, ".", ",")}}
                                                        </td>
                                                        
                                                    </tr>
                                                </tfoot>
                                            </table><!--end /table-->
                        
                                            
                                        </div><!--end /tableresponsive-->                                  
                                    </div><!--end card-body-->
                                </div>                     
                                
                            </div>   
                            <div class="col-lg-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">Chart Berdasarkan Status</h4>
                                    </div><!--end card-header-->
                                    <div class="card-body">
                                        <div class="">
                                            <div id="apex_pie1" class="apex-charts"></div>
                                        </div>                                        
                                    </div><!--end card-body-->
                                </div><!--end card-->
                            </div>
                        </div>
                                             
                    </div><!--end card -body-->
                </div>
            </div> 

        </div> <!-- end row -->
    
    </div><!-- container -->

   
</div>
<script src="{{asset('assets')}}/plugins/apexcharts/apexcharts.min.js"></script>
<script src="{{asset('assets')}}/plugins/apexcharts/irregular-data-series.js"></script>
<script src="{{asset('assets')}}/plugins/apexcharts/ohlc.js"></script>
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
    series: [
        @foreach($data as $dt)
        {{$dt->total}},
        @endforeach    

    ],
    labels: [
        @foreach($data as $dt)
        "{{$dt->nama}}",
        @endforeach
    ],
    colors: [
            @foreach($data as $dt)
            "{{$dt->color_bg}}",
            @endforeach
        ],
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
  
  var chart = new ApexCharts(
    document.querySelector("#apex_pie1"),
    options
  );
  
  chart.render();
</script>
<!-- end page content -->

@endsection