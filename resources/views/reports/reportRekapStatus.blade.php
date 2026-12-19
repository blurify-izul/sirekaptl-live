@extends('template.headerblank2')       
@section('content')    <!-- Page Content-->
<style>
    .report-table {
        border-left: solid 1px #ccc !important;
    }
    .report-table tr td{
        font-size: 12px !important;
    }
    .report-table .theadLight th {
        color: #303e67;
        background-color: #a5b3c4;
        border-color: #e9ecf5;
        font-size: 12px !important;
    }
</style>
<div class="page-content-tab page-content-popup">

    <div class="container-fluid">
       

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h6 class="page-title text-small">Laporan Rekapitulasi UNOR</h6>
                    </div><!--end card-header-->
                    <div class="card-body">

                        <div class="col-lg-12 col-12 mb-2">
                            <div class="form-group">
                                <div class="row">

                                    <div class="col-lg-2 col-2 mb-2 mt-2 mb-lg-0">
                                        <select class="form-select" id="year_from" name="year_from">
                                            <option value="">Dari Tahun</option>
                                            @for($year = 2005; $year <= (int) date('Y'); $year++)
                                                <option value="{{$year}}" @if(!empty($tahunDari) && $tahunDari == $year) selected @endif>{{$year}}</option>
                                            @endfor
                                        </select>                                        
                                    </div>

                                    <div class="col-lg-2 col-2 mb-2 mt-2 mb-lg-0">
                                        <select class="form-select" id="year_to" name="year_to">
                                            <option value="">Hingga Tahun</option>
                                            @for($year = 2005; $year <= (int) date('Y'); $year++)
                                                <option value="{{$year}}" @if(!empty($tahunHingga) && $tahunHingga == $year) selected @endif>{{$year}}</option>
                                            @endfor
                                        </select>                                        
                                    </div>

                                    <div class="col-lg-2 col-2 mb-2 mt-2 mb-lg-0">
                                        <button class="btn btn-primary btn-sm" type="button" onclick="getDataByYear()"><i class="fa fa-search"></i>&nbsp;Display</button>
                                    </div>
                                    <script>
                                        function getDataByYear()
                                        {
                                            let yearFrom = $("#year_from").val();
                                            let yearTo = $("#year_to").val();

                                            window.location = "{{url('/report-rekap-status')}}/"+yearFrom+"/"+yearTo;
                                        }
                                    </script>
                                    

                                </div>
                            </div> 
                            
                        </div> 


                        <div class="col-lg-12">                        
                            <div class="table-responsive-sm">
                                <table class="table table-bordered mb-0 table-bordered font-16 report-table">
                                    <thead class="theadLight">
                                        <tr> 
                                            <th rowspan="5" class="text-center text-white">No.</th>                               
                                            <th rowspan="5" class="text-center text-white">Unit Organisasi</th>                                
                                            <th rowspan="5" class="text-center text-white">Total Rekomendasi</th>                                
                                            <th colspan="6" class="bg-sudah text-center text-white">Status Selesai</th>
                                            <th colspan="14" class="bg-pink text-center text-white">Belum Selesai</th>                              
                                        </tr>                                        
                                        <tr>
                                            <th rowspan="3" colspan="2" class="bg-success text-center text-white">SS<br>(Status 1)</th>
                                            <th rowspan="3" colspan="2" class="bg-blue text-center text-white">TPTD<br>(Status 4)</th>                            
                                            <th rowspan="3" colspan="2" class="bg-sudah text-center text-white">TOTAL</th>
                                            <th colspan="6" class="bg-warning text-center text-white">BS (Status 2)</th>
                                            <th colspan="6" class="bg-danger text-center text-white">BT (Status 3)</th>
                                            <th rowspan="3" colspan="2" class="bg-pink text-center text-white">TOTAL</th>                                            
                                        </tr>
                                        <tr>
                                            <th colspan="6" class="bg-warning text-center text-white">POSISI TINDAK LANJUT</th>
                                            <th colspan="6" class="bg-danger text-center text-white">POSISI TINDAK LANJUT</th>
                                        </tr>
                                        <tr>
                                            <th class="bg-warning text-center text-white">Satker</th>
                                            <th class="bg-warning text-center text-white">UKI</th>
                                            <th class="bg-warning text-center text-white">ITJEN</th>
                                            <th class="bg-warning text-center text-white">SIPTL</th>
                                            <th colspan="2" class="bg-warning text-center text-white">Total</th>
                                            <th class="bg-danger text-center text-white">Satker</th>
                                            <th class="bg-danger text-center text-white">UKI</th>
                                            <th class="bg-danger text-center text-white">ITJEN</th>
                                            <th class="bg-danger text-center text-white">SIPTL</th>
                                            <th colspan="2" class="bg-danger text-center text-white">Total</th>
                                        </tr>
                                        <tr>                                
                                            <th class="bg-success text-center text-white">JML</th>
                                            <th class="bg-success text-center text-white">%</th>  
                                            <th class="bg-blue text-center text-white">JML</th>
                                            <th class="bg-blue text-center text-white">%</th>
                                            <th class="bg-sudah text-center text-white">JML</th>
                                            <th class="bg-sudah text-center text-white">%</th>
                                            <th class="bg-warning text-center text-white">JML</th>
                                            <th class="bg-warning text-center text-white">JML</th>
                                            <th class="bg-warning text-center text-white">JML</th>
                                            <th class="bg-warning text-center text-white">JML</th>
                                            <th class="bg-warning text-center text-white">JML</th>
                                            <th class="bg-warning text-center text-white">%</th>                                             
                                            <th class="bg-danger text-center text-white">JML</th>
                                            <th class="bg-danger text-center text-white">JML</th>
                                            <th class="bg-danger text-center text-white">JML</th>
                                            <th class="bg-danger text-center text-white">JML</th>
                                            <th class="bg-danger text-center text-white">JML</th>
                                            <th class="bg-danger text-center text-white">%</th> 
                                            <th class="bg-pink text-center text-white">JML</th>
                                            <th class="bg-pink text-center text-white">%</th>                          
                                        </tr>
                                        <tr>
                                            <th class="text-center text-white">1</th>
                                            <th class="text-center text-white">2</th>
                                            <th class="text-center text-white">3</th>
                                            <th class="text-center text-white bg-success">4</th>
                                            <th class="text-center text-white bg-success">5</th>
                                            <th class="text-center text-white bg-blue">6</th>
                                            <th class="text-center text-white bg-blue">7</th>
                                            <th class="text-center text-white bg-sudah">8</th>
                                            <th class="text-center text-white bg-sudah">9</th>
                                            <th class="text-center text-white bg-warning">10</th>
                                            <th class="text-center text-white bg-warning">11</th>
                                            <th class="text-center text-white bg-warning">12</th>
                                            <th class="text-center text-white bg-warning">13</th>
                                            <th class="text-center text-white bg-warning">14</th>
                                            <th class="text-center text-white bg-warning">15</th>
                                            <th class="text-center text-white bg-danger">16</th>
                                            <th class="text-center text-white bg-danger">17</th>
                                            <th class="text-center text-white bg-danger">18</th>
                                            <th class="text-center text-white bg-danger">19</th>
                                            <th class="text-center text-white bg-danger">20</th>
                                            <th class="text-center text-white bg-danger">21</th>                                            
                                            <th class="text-center text-white bg-pink">22</th>                                            
                                            <th class="text-center text-white bg-pink">23</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $TOTAL_REKOMENDASI = 0;
                                            $SS = 0;
                                            $TPTD = 0;
                                            $BS_SATKER = 0;
                                            $BS_UKI = 0;
                                            $BS_ITJEN = 0;
                                            $BS_SIPTL = 0;
                                            $BS = 0;
                                            $BT_SATKER = 0;
                                            $BT_UKI = 0;
                                            $BT_ITJEN = 0;
                                            $BT_SIPTL = 0;
                                            $BT = 0;
                                            $total_SemuaStatus = 0;
                                            $persen_SemuaStatus = 0;
                                        @endphp
                                        @foreach ($data as $dt)
                                            @php
                                                $dt->BS = $dt->BS_SATKER + $dt->BS_UKI + $dt->BS_ITJEN + $dt->BS_SIPTL;

                                                $TOTAL_REKOMENDASI = $TOTAL_REKOMENDASI + $dt->TOTAL_REKOMENDASI;
                                                $SS = $SS + $dt->SS;
                                                $TPTD = $TPTD + $dt->TPTD;
                                                $BS_SATKER = $BS_SATKER + $dt->BS_SATKER;
                                                $BS_UKI = $BS_UKI + $dt->BS_UKI;
                                                $BS_ITJEN = $BS_ITJEN + $dt->BS_ITJEN;
                                                $BS_SIPTL = $BS_SIPTL + $dt->BS_SIPTL;
                                                $BS = $BS + $dt->BS;
                                                $BT_SATKER = $BT_SATKER + $dt->BT_SATKER;
                                                $BT_UKI = $BT_UKI + $dt->BT_UKI;
                                                $BT_ITJEN = $BT_ITJEN + $dt->BT_ITJEN;
                                                $BT_SIPTL = $BT_SIPTL + $dt->BT_SIPTL;
                                                $BT = $BT + $dt->BT;
                                            @endphp
                                        <tr>
                                            <td class="text-end">{{$loop->index+1}}.</td>
                                            <td><a href="{{url('/report-rekap-status-satker')}}/{{$dt->ID_UNOR}}/{{$tahunDari}}/{{$tahunHingga}}"><i class="ti ti-search"></i> {{$dt->UNOR}}</a></td>
                                            <td class="text-end">{{$dt->TOTAL_REKOMENDASI}}</td>
                                            <td class="text-end">{{$dt->SS}}</td>
                                            <td class="text-end">{{number_format(($dt->SS / $dt->TOTAL_REKOMENDASI) * 100, 2, ",", ".")}}%</td>
                                            <td class="text-end">{{$dt->TPTD}}</td>
                                            <td class="text-end">{{number_format(($dt->TPTD / $dt->TOTAL_REKOMENDASI) * 100, 2, ",", ".")}}%</td>
                                            <td class="text-end">{{$dt->SS + $dt->TPTD}}</td>
                                            <td class="text-end">{{number_format((($dt->SS + $dt->TPTD) / $dt->TOTAL_REKOMENDASI) * 100, 2, ",", ".")}}%</td>
                                            <td class="text-end">{{$dt->BS_SATKER}}</td>
                                            <td class="text-end">{{$dt->BS_UKI}}</td>
                                            <td class="text-end">{{$dt->BS_ITJEN}}</td>
                                            <td class="text-end">{{$dt->BS_SIPTL}}</td>
                                            <td class="text-end">{{$dt->BS}}</td>
                                            <td class="text-end">{{number_format(($dt->BS / $dt->TOTAL_REKOMENDASI) * 100, 2, ",", ".")}}%</td>
                                            <td class="text-end">{{$dt->BT_SATKER}}</td>
                                            <td class="text-end">{{$dt->BT_UKI}}</td>
                                            <td class="text-end">{{$dt->BT_ITJEN}}</td>
                                            <td class="text-end">{{$dt->BT_SIPTL}}</td>
                                            <td class="text-end">{{$dt->BT}}</td>
                                            <td class="text-end">{{number_format(($dt->BT / $dt->TOTAL_REKOMENDASI) * 100, 2, ",", ".")}}%</td>
                                            <td class="text-end">
                                                @php
                                                $totalSemuaStatus = $dt->BS + $dt->BT;                                                
                                                $total_SemuaStatus = $totalSemuaStatus + $total_SemuaStatus;
                                                @endphp
                                                {{$totalSemuaStatus}}
                                            </td>
                                            <td class="text-end">
                                                @php
                                                $persenSemuaStatus = number_format($totalSemuaStatus / $dt->TOTAL_REKOMENDASI, 2, ".", ",");
                                                $persen_SemuaStatus = $persenSemuaStatus + $persen_SemuaStatus;
                                                @endphp
                                                {{$persenSemuaStatus}}%
                                            </td>
                                        </tr>                                            
                                        @endforeach
                                        <thead class="theadLight">
                                            <tr>
                                                <th>&nbsp;</th>
                                                <th>&nbsp;</th>
                                                <th class="text-end">{{$TOTAL_REKOMENDASI}}</th>
                                                <th class="text-end">{{$SS}}</th>
                                                <th class="text-end">{{number_format(($SS / $TOTAL_REKOMENDASI) * 100, 2, ",", ".")}}%</th>
                                                <th class="text-end">{{$TPTD}}</th>
                                                <th class="text-end">{{number_format(($TPTD / $TOTAL_REKOMENDASI) * 100, 2, ",", ".")}}%</th>
                                                <th class="text-end">{{$SS}}</th>
                                                <th class="text-end">{{number_format(($SS / $TOTAL_REKOMENDASI) * 100, 2, ",", ".")}}%</th>
                                                <th class="text-end">{{$BS_SATKER}}</th>
                                                <th class="text-end">{{$BS_UKI}}</th>
                                                <th class="text-end">{{$BS_ITJEN}}</th>
                                                <th class="text-end">{{$BS_SIPTL}}</th>
                                                <th class="text-end">{{$BS}}</th>
                                                <th class="text-end">{{number_format(($BS / $TOTAL_REKOMENDASI) * 100, 2, ",", ".")}}%</th>
                                                <th class="text-end">{{$BT_SATKER}}</th>
                                                <th class="text-end">{{$BT_UKI}}</th>
                                                <th class="text-end">{{$BT_ITJEN}}</th>
                                                <th class="text-end">{{$BT_SIPTL}}</th>
                                                <th class="text-end">{{$BT}}</th>
                                                <th class="text-end">{{number_format(($BT / $TOTAL_REKOMENDASI) * 100, 2, ",", ".")}}%</th>
                                                <th class="text-end">{{$total_SemuaStatus}}</th>
                                                <th class="text-end">{{$persen_SemuaStatus}}%</th>
                                                
                                            </tr>
                                        </thead>
                                    </tbody>
                                    
                                </table><!--end /table-->
            
                                
                            </div><!--end /tableresponsive-->
                        </div>                        
                    </div><!--end card -body-->
                </div>
            </div> 

        </div> <!-- end row -->
    
    </div><!-- container -->

   
</div>


<!-- end page content -->

@endsection