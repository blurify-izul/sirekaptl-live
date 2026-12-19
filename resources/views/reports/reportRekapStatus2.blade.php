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
     .nominal-table {
        width: 100%;            /* penuh selebar sel, jadi semua baris dalam satu kolom sama lebar */
        margin: 0;
        border-collapse: collapse;
    }
    .nominal-table tbody tr td {
        border: none !important;
        padding: 1px 4px;
        white-space: nowrap;    /* angka tidak turun baris */
    }
    .nominal-table tbody tr td:first-child {
        width: 1%;              /* label IDR / USD / EU / KRW seukuran isinya, di kiri */
        text-align: left;
    }
    .nominal-table tbody tr td:last-child {
        text-align: right;      /* semua nilai rata kanan */
    }
    
    .theadLight tr th .nominal-table tbody tr td {
        border: none !important;
        padding: 1px 4px;
        white-space: nowrap;    /* angka tidak turun baris */
        font-weight:  bold;
    }
</style>
<div class="card">
    <div class="card-body">
        
        <div class="col-lg-12">                        
            <div class="table-responsive-sm">
                <div class="mb-2">
                    <button class="btn btn-primary btn-sm" onclick="exportTableToExcel('dataRekap', 'dataRekap.xls')">
                        <i class="fa fa-file-excel"></i> Excel
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered mb-0 table-bordered font-16 report-table" id="dataRekap">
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
                                $SS_TPTD = 0;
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
                                    $SS_TPTD = $SS_TPTD + $dt->TPTD + $dt->SS;
                                    $TPTD = $TPTD + $dt->TPTD;

                                    ////
                                    $BS_SATKER = $BS_SATKER + $dt->BS_SATKER;
                                    $BS_UKI = $BS_UKI + $dt->BS_UKI;
                                    $BS_ITJEN = $BS_ITJEN + $dt->BS_ITJEN;
                                    $BS_SIPTL = $BS_SIPTL + $dt->BS_SIPTL;

                                    $dt->BS = $dt->BS_SATKER + $dt->BS_UKI + $dt->BS_ITJEN + $dt->BS_SIPTL;
                                    $BS = $BS + $dt->BS;


                                    //
                                    $BT_SATKER = $BT_SATKER + $dt->BT_SATKER;
                                    $BT_UKI = $BT_UKI + $dt->BT_UKI;
                                    $BT_ITJEN = $BT_ITJEN + $dt->BT_ITJEN;
                                    $BT_SIPTL = $BT_SIPTL + $dt->BT_SIPTL;
                                    
                                    $dt->BT = $dt->BT_SATKER + $dt->BT_UKI + $dt->BT_ITJEN + $dt->BT_SIPTL;
                                    $BT = $BT + $dt->BT;
                                    
                                @endphp
                            <tr>
                                <td class="text-end">{{$loop->index+1}}.</td>
                                <td><a href="javascript:showDetail({{$dt->ID_UNOR}})"><i class="ti ti-search"></i> {{$dt->UNOR}}</a></td>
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
                                    $persenSemuaStatus = number_format(($totalSemuaStatus / $dt->TOTAL_REKOMENDASI) * 100, 2, ".", ",") ;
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
                                    <th class="text-end">{{$SS_TPTD}}</th>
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
                                    <th class="text-end">{{number_format(($total_SemuaStatus / $TOTAL_REKOMENDASI) * 100, 2, ",", ".")}}%</th>
                                    
                                </tr>
                            </thead>
                        </tbody>
                        
                    </table><!--end /table-->
                </div>
                
            </div><!--end /tableresponsive-->
        </div>     
        
        
        <div class="col-lg-12 pt-2">                        
            <div class="table-responsive-sm">
                <div class="mb-2">
                    <button class="btn btn-primary btn-sm" onclick="exportTableToExcel('dataRekapNilai', 'dataRekapNilai.xls')">
                        <i class="fa fa-file-excel"></i> Excel
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered mb-0 table-bordered font-16 report-table" id="dataRekapNilai">
                                        <thead class="theadLight">
                            <tr> 
                                <th rowspan="5" class="text-center text-white">No.</th>                               
                                <th rowspan="5" class="text-center text-white">Unit Organisasi</th>                                
                                <th rowspan="5" class="text-center text-white">Total Nilai Rekomendasi</th>                                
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
                                $TOTAL_REKOMENDASI_USD = 0;
                                $SS_USD = 0;
                                $TPTD_USD = 0;
                                $BS_SATKER_USD = 0;
                                $BS_UKI_USD = 0;
                                $BS_ITJEN_USD = 0;
                                $BS_SIPTL_USD = 0;
                                $BS_USD = 0;
                                $BT_SATKER_USD = 0;
                                $BT_UKI_USD = 0;
                                $BT_ITJEN_USD = 0;
                                $BT_SIPTL_USD = 0;
                                $BT_USD = 0;
                                $total_SemuaStatus_USD = 0;
                                $TOTAL_REKOMENDASI_EU = 0;
                                $SS_EU = 0;
                                $TPTD_EU = 0;
                                $BS_SATKER_EU = 0;
                                $BS_UKI_EU = 0;
                                $BS_ITJEN_EU = 0;
                                $BS_SIPTL_EU = 0;
                                $BS_EU = 0;
                                $BT_SATKER_EU = 0;
                                $BT_UKI_EU = 0;
                                $BT_ITJEN_EU = 0;
                                $BT_SIPTL_EU = 0;
                                $BT_EU = 0;
                                $total_SemuaStatus_EU = 0;
                                $TOTAL_REKOMENDASI_KRW = 0;
                                $SS_KRW = 0;
                                $TPTD_KRW = 0;
                                $BS_SATKER_KRW = 0;
                                $BS_UKI_KRW = 0;
                                $BS_ITJEN_KRW = 0;
                                $BS_SIPTL_KRW = 0;
                                $BS_KRW = 0;
                                $BT_SATKER_KRW = 0;
                                $BT_UKI_KRW = 0;
                                $BT_ITJEN_KRW = 0;
                                $BT_SIPTL_KRW = 0;
                                $BT_KRW = 0;
                                $total_SemuaStatus_KRW = 0;
                            @endphp
                            @foreach ($data2 as $dt)
                                @php
                                    $dt->BS = $dt->BS_SATKER + $dt->BS_UKI + $dt->BS_ITJEN + $dt->BS_SIPTL;

                                    $TOTAL_REKOMENDASI = $TOTAL_REKOMENDASI + $dt->TOTAL_REKOMENDASI;
                                    $SS = $SS + $dt->TPTD + $dt->SS;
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

                                    $dt->BS_USD = $dt->BS_SATKER_USD + $dt->BS_UKI_USD + $dt->BS_ITJEN_USD + $dt->BS_SIPTL_USD;

                                    $TOTAL_REKOMENDASI_USD = $TOTAL_REKOMENDASI_USD + $dt->TOTAL_REKOMENDASI_USD;
                                    $SS_USD = $SS_USD + $dt->TPTD_USD + $dt->SS_USD;
                                    $TPTD_USD = $TPTD_USD + $dt->TPTD_USD;
                                    $BS_SATKER_USD = $BS_SATKER_USD + $dt->BS_SATKER_USD;
                                    $BS_UKI_USD = $BS_UKI_USD + $dt->BS_UKI_USD;
                                    $BS_ITJEN_USD = $BS_ITJEN_USD + $dt->BS_ITJEN_USD;
                                    $BS_SIPTL_USD = $BS_SIPTL_USD + $dt->BS_SIPTL_USD;
                                    $BS_USD = $BS_USD + $dt->BS_USD;
                                    $BT_SATKER_USD = $BT_SATKER_USD + $dt->BT_SATKER_USD;
                                    $BT_UKI_USD = $BT_UKI_USD + $dt->BT_UKI_USD;
                                    $BT_ITJEN_USD = $BT_ITJEN_USD + $dt->BT_ITJEN_USD;
                                    $BT_SIPTL_USD = $BT_SIPTL_USD + $dt->BT_SIPTL_USD;
                                    $BT_USD = $BT_USD + $dt->BT_USD;

                                    $dt->BS_EU = $dt->BS_SATKER_EU + $dt->BS_UKI_EU + $dt->BS_ITJEN_EU + $dt->BS_SIPTL_EU;

                                    $TOTAL_REKOMENDASI_EU = $TOTAL_REKOMENDASI_EU + $dt->TOTAL_REKOMENDASI_EU;
                                    $SS_EU = $SS_EU + $dt->TPTD_EU + $dt->SS_EU;
                                    $TPTD_EU = $TPTD_EU + $dt->TPTD_EU;
                                    $BS_SATKER_EU = $BS_SATKER_EU + $dt->BS_SATKER_EU;
                                    $BS_UKI_EU = $BS_UKI_EU + $dt->BS_UKI_EU;
                                    $BS_ITJEN_EU = $BS_ITJEN_EU + $dt->BS_ITJEN_EU;
                                    $BS_SIPTL_EU = $BS_SIPTL_EU + $dt->BS_SIPTL_EU;
                                    $BS_EU = $BS_EU + $dt->BS_EU;
                                    $BT_SATKER_EU = $BT_SATKER_EU + $dt->BT_SATKER_EU;
                                    $BT_UKI_EU = $BT_UKI_EU + $dt->BT_UKI_EU;
                                    $BT_ITJEN_EU = $BT_ITJEN_EU + $dt->BT_ITJEN_EU;
                                    $BT_SIPTL_EU = $BT_SIPTL_EU + $dt->BT_SIPTL_EU;
                                    $BT_EU = $BT_EU + $dt->BT_EU;

                                    $dt->BS_KRW = $dt->BS_SATKER_KRW + $dt->BS_UKI_KRW + $dt->BS_ITJEN_KRW + $dt->BS_SIPTL_KRW;

                                    $TOTAL_REKOMENDASI_KRW = $TOTAL_REKOMENDASI_KRW + $dt->TOTAL_REKOMENDASI_KRW;
                                    $SS_KRW = $SS_KRW + $dt->TPTD_KRW + $dt->SS_KRW;
                                    $TPTD_KRW = $TPTD_KRW + $dt->TPTD_KRW;
                                    $BS_SATKER_KRW = $BS_SATKER_KRW + $dt->BS_SATKER_KRW;
                                    $BS_UKI_KRW = $BS_UKI_KRW + $dt->BS_UKI_KRW;
                                    $BS_ITJEN_KRW = $BS_ITJEN_KRW + $dt->BS_ITJEN_KRW;
                                    $BS_SIPTL_KRW = $BS_SIPTL_KRW + $dt->BS_SIPTL_KRW;
                                    $BS_KRW = $BS_KRW + $dt->BS_KRW;
                                    $BT_SATKER_KRW = $BT_SATKER_KRW + $dt->BT_SATKER_KRW;
                                    $BT_UKI_KRW = $BT_UKI_KRW + $dt->BT_UKI_KRW;
                                    $BT_ITJEN_KRW = $BT_ITJEN_KRW + $dt->BT_ITJEN_KRW;
                                    $BT_SIPTL_KRW = $BT_SIPTL_KRW + $dt->BT_SIPTL_KRW;
                                    $BT_KRW = $BT_KRW + $dt->BT_KRW;

                                @endphp
                            <tr>
                                <td class="text-end">{{$loop->index+1}}.</td>
                                <td><a href="javascript:showDetail({{$dt->ID_UNOR}})"><i class="ti ti-search"></i> {{$dt->UNOR}}</a></td>
                                <td class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($dt->TOTAL_REKOMENDASI, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($dt->TOTAL_REKOMENDASI_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($dt->TOTAL_REKOMENDASI_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($dt->TOTAL_REKOMENDASI_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </td>
                                <td class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($dt->SS, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($dt->SS_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($dt->SS_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($dt->SS_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </td>
                                <td class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format(($dt->SS / $dt->TOTAL_REKOMENDASI) * 100, )}}%</td></tr>
                                        <tr><td>USD. </td><td>{{number_format(($dt->TOTAL_REKOMENDASI_USD == 0 ? 0 : ($dt->SS_USD / $dt->TOTAL_REKOMENDASI_USD) * 100), 2, ",", ".")}}%</td></tr>
                                        <tr><td>EU.</td><td>{{number_format(($dt->TOTAL_REKOMENDASI_EU == 0 ? 0 : ($dt->SS_EU / $dt->TOTAL_REKOMENDASI_EU) * 100), 2, ",", ".")}}%</td></tr>
                                        <tr><td>KRW</td><td>{{number_format(($dt->TOTAL_REKOMENDASI_KRW == 0 ? 0 : ($dt->SS_KRW / $dt->TOTAL_REKOMENDASI_KRW) * 100), 2, ",", ".")}}%</td></tr>
                                    </table>
                                </td>
                                <td class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($dt->TPTD, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($dt->TPTD_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($dt->TPTD_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($dt->TPTD_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </td>
                                <td class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format(($dt->TPTD / $dt->TOTAL_REKOMENDASI) * 100, 2, ",", ".")}}%</td></tr>
                                        <tr><td>USD. </td><td>{{number_format(($dt->TOTAL_REKOMENDASI_USD == 0 ? 0 : ($dt->TPTD_USD / $dt->TOTAL_REKOMENDASI_USD) * 100), 2, ",", ".")}}%</td></tr>
                                        <tr><td>EU.</td><td>{{number_format(($dt->TOTAL_REKOMENDASI_EU == 0 ? 0 : ($dt->TPTD_EU / $dt->TOTAL_REKOMENDASI_EU) * 100), 2, ",", ".")}}%</td></tr>
                                        <tr><td>KRW</td><td>{{number_format(($dt->TOTAL_REKOMENDASI_KRW == 0 ? 0 : ($dt->TPTD_KRW / $dt->TOTAL_REKOMENDASI_KRW) * 100), 2, ",", ".")}}%</td></tr>
                                    </table>
                                </td>
                                <td class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($dt->SS + $dt->TPTD, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($dt->SS_USD + $dt->TPTD_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($dt->SS_EU + $dt->TPTD_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($dt->SS_KRW + $dt->TPTD_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </td>
                                <td class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format((($dt->SS + $dt->TPTD) / $dt->TOTAL_REKOMENDASI) * 100, 2, ",", ".")}}%</td></tr>
                                        <tr><td>USD. </td><td>{{number_format(($dt->TOTAL_REKOMENDASI_USD == 0 ? 0 : (($dt->SS_USD + $dt->TPTD_USD) / $dt->TOTAL_REKOMENDASI_USD) * 100), 2, ",", ".")}}%</td></tr>
                                        <tr><td>EU.</td><td>{{number_format(($dt->TOTAL_REKOMENDASI_EU == 0 ? 0 : (($dt->SS_EU + $dt->TPTD_EU) / $dt->TOTAL_REKOMENDASI_EU) * 100), 2, ",", ".")}}%</td></tr>
                                        <tr><td>KRW</td><td>{{number_format(($dt->TOTAL_REKOMENDASI_KRW == 0 ? 0 : (($dt->SS_KRW + $dt->TPTD_KRW) / $dt->TOTAL_REKOMENDASI_KRW) * 100), 2, ",", ".")}}%</td></tr>
                                    </table>
                                </td>
                                <td class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($dt->BS_SATKER, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($dt->BS_SATKER_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($dt->BS_SATKER_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($dt->BS_SATKER_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </td>
                                <td class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($dt->BS_UKI, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($dt->BS_UKI_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($dt->BS_UKI_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($dt->BS_UKI_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </td>
                                <td class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($dt->BS_ITJEN, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($dt->BS_ITJEN_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($dt->BS_ITJEN_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($dt->BS_ITJEN_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </td>
                                <td class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($dt->BS_SIPTL, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($dt->BS_SIPTL_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($dt->BS_SIPTL_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($dt->BS_SIPTL_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </td>
                                <td class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($dt->BS, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($dt->BS_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($dt->BS_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($dt->BS_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </td>
                                <td class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format(($dt->BS / $dt->TOTAL_REKOMENDASI) * 100, 2, ",", ".")}}%</td></tr>
                                        <tr><td>USD. </td><td>{{number_format(($dt->TOTAL_REKOMENDASI_USD == 0 ? 0 : ($dt->BS_USD / $dt->TOTAL_REKOMENDASI_USD) * 100), 2, ",", ".")}}%</td></tr>
                                        <tr><td>EU.</td><td>{{number_format(($dt->TOTAL_REKOMENDASI_EU == 0 ? 0 : ($dt->BS_EU / $dt->TOTAL_REKOMENDASI_EU) * 100), 2, ",", ".")}}%</td></tr>
                                        <tr><td>KRW</td><td>{{number_format(($dt->TOTAL_REKOMENDASI_KRW == 0 ? 0 : ($dt->BS_KRW / $dt->TOTAL_REKOMENDASI_KRW) * 100), 2, ",", ".")}}%</td></tr>
                                    </table>
                                </td>
                                <td class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($dt->BT_SATKER, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($dt->BT_SATKER_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($dt->BT_SATKER_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($dt->BT_SATKER_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </td>
                                <td class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($dt->BT_UKI, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($dt->BT_UKI_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($dt->BT_UKI_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($dt->BT_UKI_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </td>
                                <td class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($dt->BT_ITJEN, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($dt->BT_ITJEN_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($dt->BT_ITJEN_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($dt->BT_ITJEN_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </td>
                                <td class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($dt->BT_SIPTL, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($dt->BT_SIPTL_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($dt->BT_SIPTL_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($dt->BT_SIPTL_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </td>
                                <td class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($dt->BT, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($dt->BT_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($dt->BT_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($dt->BT_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </td>
                                <td class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format(($dt->BT / $dt->TOTAL_REKOMENDASI) * 100, 2, ",", ".")}}%</td></tr>
                                        <tr><td>USD. </td><td>{{number_format(($dt->TOTAL_REKOMENDASI_USD == 0 ? 0 : ($dt->BT_USD / $dt->TOTAL_REKOMENDASI_USD) * 100), 2, ",", ".")}}%</td></tr>
                                        <tr><td>EU.</td><td>{{number_format(($dt->TOTAL_REKOMENDASI_EU == 0 ? 0 : ($dt->BT_EU / $dt->TOTAL_REKOMENDASI_EU) * 100), 2, ",", ".")}}%</td></tr>
                                        <tr><td>KRW</td><td>{{number_format(($dt->TOTAL_REKOMENDASI_KRW == 0 ? 0 : ($dt->BT_KRW / $dt->TOTAL_REKOMENDASI_KRW) * 100), 2, ",", ".")}}%</td></tr>
                                    </table>
                                </td>
                                <td class="text-end">
                                    @php
                                    $totalSemuaStatus = $dt->BS + $dt->BT;
                                    $total_SemuaStatus = $totalSemuaStatus + $total_SemuaStatus;
                                    $totalSemuaStatus_USD = $dt->BS_USD + $dt->BT_USD;
                                    $total_SemuaStatus_USD = $totalSemuaStatus_USD + $total_SemuaStatus_USD;
                                    $totalSemuaStatus_EU = $dt->BS_EU + $dt->BT_EU;
                                    $total_SemuaStatus_EU = $totalSemuaStatus_EU + $total_SemuaStatus_EU;
                                    $totalSemuaStatus_KRW = $dt->BS_KRW + $dt->BT_KRW;
                                    $total_SemuaStatus_KRW = $totalSemuaStatus_KRW + $total_SemuaStatus_KRW;
                                    @endphp

                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($totalSemuaStatus, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($totalSemuaStatus_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($totalSemuaStatus_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($totalSemuaStatus_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </td>
                                <td class="text-end">
                                    @php
                                    $persenSemuaStatus = number_format(($totalSemuaStatus / $dt->TOTAL_REKOMENDASI) * 100, 2, ".", ",") ;
                                    $persen_SemuaStatus = $persenSemuaStatus + $persen_SemuaStatus;
                                    $persenSemuaStatus_USD = $dt->TOTAL_REKOMENDASI_USD == 0 ? 0 : ($totalSemuaStatus_USD / $dt->TOTAL_REKOMENDASI_USD) * 100;
                                    $persenSemuaStatus_EU = $dt->TOTAL_REKOMENDASI_EU == 0 ? 0 : ($totalSemuaStatus_EU / $dt->TOTAL_REKOMENDASI_EU) * 100;
                                    $persenSemuaStatus_KRW = $dt->TOTAL_REKOMENDASI_KRW == 0 ? 0 : ($totalSemuaStatus_KRW / $dt->TOTAL_REKOMENDASI_KRW) * 100;
                                    @endphp

                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($persenSemuaStatus, 2, ",", ".")}}%</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($persenSemuaStatus_USD, 2, ",", ".")}}%</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($persenSemuaStatus_EU, 2, ",", ".")}}%</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($persenSemuaStatus_KRW, 2, ",", ".")}}%</td></tr>
                                    </table>
                                </td>
                            </tr>                                            
                            @endforeach
                            <thead class="theadLight">
                                <tr>
                                    <th>&nbsp;</th>
                                    <th>&nbsp;</th>
                                <th class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($TOTAL_REKOMENDASI, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($TOTAL_REKOMENDASI_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($TOTAL_REKOMENDASI_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($TOTAL_REKOMENDASI_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </th>
                                <th class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($SS, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($SS_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($SS_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($SS_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </th>
                                <th class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format(($SS / $TOTAL_REKOMENDASI) * 100, 2, ",", ".")}}%</td></tr>
                                        <tr><td>USD. </td><td>{{number_format(($TOTAL_REKOMENDASI_USD == 0 ? 0 : ($SS_USD / $TOTAL_REKOMENDASI_USD) * 100), 2, ",", ".")}}%</td></tr>
                                        <tr><td>EU.</td><td>{{number_format(($TOTAL_REKOMENDASI_EU == 0 ? 0 : ($SS_EU / $TOTAL_REKOMENDASI_EU) * 100), 2, ",", ".")}}%</td></tr>
                                        <tr><td>KRW</td><td>{{number_format(($TOTAL_REKOMENDASI_KRW == 0 ? 0 : ($SS_KRW / $TOTAL_REKOMENDASI_KRW) * 100), 2, ",", ".")}}%</td></tr>
                                    </table>
                                </th>
                                <th class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($TPTD, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($TPTD_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($TPTD_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($TPTD_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </th>
                                <th class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format(($TPTD / $TOTAL_REKOMENDASI) * 100, 2, ",", ".")}}%</td></tr>
                                        <tr><td>USD. </td><td>{{number_format(($TOTAL_REKOMENDASI_USD == 0 ? 0 : ($TPTD_USD / $TOTAL_REKOMENDASI_USD) * 100), 2, ",", ".")}}%</td></tr>
                                        <tr><td>EU.</td><td>{{number_format(($TOTAL_REKOMENDASI_EU == 0 ? 0 : ($TPTD_EU / $TOTAL_REKOMENDASI_EU) * 100), 2, ",", ".")}}%</td></tr>
                                        <tr><td>KRW</td><td>{{number_format(($TOTAL_REKOMENDASI_KRW == 0 ? 0 : ($TPTD_KRW / $TOTAL_REKOMENDASI_KRW) * 100), 2, ",", ".")}}%</td></tr>
                                    </table>
                                </th>
                                <th class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($SS, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($SS_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($SS_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($SS_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </th>
                                <th class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format(($SS / $TOTAL_REKOMENDASI) * 100, 2, ",", ".")}}%</td></tr>
                                        <tr><td>USD. </td><td>{{number_format(($TOTAL_REKOMENDASI_USD == 0 ? 0 : ($SS_USD / $TOTAL_REKOMENDASI_USD) * 100), 2, ",", ".")}}%</td></tr>
                                        <tr><td>EU.</td><td>{{number_format(($TOTAL_REKOMENDASI_EU == 0 ? 0 : ($SS_EU / $TOTAL_REKOMENDASI_EU) * 100), 2, ",", ".")}}%</td></tr>
                                        <tr><td>KRW</td><td>{{number_format(($TOTAL_REKOMENDASI_KRW == 0 ? 0 : ($SS_KRW / $TOTAL_REKOMENDASI_KRW) * 100), 2, ",", ".")}}%</td></tr>
                                    </table>
                                </th>
                                <th class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($BS_SATKER, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($BS_SATKER_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($BS_SATKER_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($BS_SATKER_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </th>
                                <th class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($BS_UKI, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($BS_UKI_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($BS_UKI_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($BS_UKI_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </th>
                                <th class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($BS_ITJEN, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($BS_ITJEN_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($BS_ITJEN_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($BS_ITJEN_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </th>
                                <th class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($BS_SIPTL, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($BS_SIPTL_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($BS_SIPTL_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($BS_SIPTL_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </th>
                                <th class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($BS, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($BS_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($BS_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($BS_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </th>
                                <th class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format(($BS / $TOTAL_REKOMENDASI) * 100, 2, ",", ".")}}%</td></tr>
                                        <tr><td>USD. </td><td>{{number_format(($TOTAL_REKOMENDASI_USD == 0 ? 0 : ($BS_USD / $TOTAL_REKOMENDASI_USD) * 100), 2, ",", ".")}}%</td></tr>
                                        <tr><td>EU.</td><td>{{number_format(($TOTAL_REKOMENDASI_EU == 0 ? 0 : ($BS_EU / $TOTAL_REKOMENDASI_EU) * 100), 2, ",", ".")}}%</td></tr>
                                        <tr><td>KRW</td><td>{{number_format(($TOTAL_REKOMENDASI_KRW == 0 ? 0 : ($BS_KRW / $TOTAL_REKOMENDASI_KRW) * 100), 2, ",", ".")}}%</td></tr>
                                    </table>
                                </th>
                                <th class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($BT_SATKER, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($BT_SATKER_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($BT_SATKER_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($BT_SATKER_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </th>
                                <th class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($BT_UKI, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($BT_UKI_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($BT_UKI_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($BT_UKI_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </th>
                                <th class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($BT_ITJEN, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($BT_ITJEN_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($BT_ITJEN_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($BT_ITJEN_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </th>
                                <th class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($BT_SIPTL, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($BT_SIPTL_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($BT_SIPTL_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($BT_SIPTL_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </th>
                                <th class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($BT, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($BT_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($BT_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($BT_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </th>
                                <th class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format(($BT / $TOTAL_REKOMENDASI) * 100, 2, ",", ".")}}%</td></tr>
                                        <tr><td>USD. </td><td>{{number_format(($TOTAL_REKOMENDASI_USD == 0 ? 0 : ($BT_USD / $TOTAL_REKOMENDASI_USD) * 100), 2, ",", ".")}}%</td></tr>
                                        <tr><td>EU.</td><td>{{number_format(($TOTAL_REKOMENDASI_EU == 0 ? 0 : ($BT_EU / $TOTAL_REKOMENDASI_EU) * 100), 2, ",", ".")}}%</td></tr>
                                        <tr><td>KRW</td><td>{{number_format(($TOTAL_REKOMENDASI_KRW == 0 ? 0 : ($BT_KRW / $TOTAL_REKOMENDASI_KRW) * 100), 2, ",", ".")}}%</td></tr>
                                    </table>
                                </th>
                                <th class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format($total_SemuaStatus, 2, ",", ".")}}</td></tr>
                                        <tr><td>USD. </td><td>{{number_format($total_SemuaStatus_USD, 2, ",", ".")}}</td></tr>
                                        <tr><td>EU.</td><td>{{number_format($total_SemuaStatus_EU, 2, ",", ".")}}</td></tr>
                                        <tr><td>KRW</td><td>{{number_format($total_SemuaStatus_KRW, 2, ",", ".")}}</td></tr>
                                    </table>
                                </th>
                                <th class="text-end">
                                    <table class="nominal-table ">
                                        <tr><td>IDR. </td><td>{{number_format(($total_SemuaStatus / $TOTAL_REKOMENDASI) * 100, 2, ",", ".")}}%</td></tr>
                                        <tr><td>USD. </td><td>{{number_format(($TOTAL_REKOMENDASI_USD == 0 ? 0 : ($total_SemuaStatus_USD / $TOTAL_REKOMENDASI_USD) * 100), 2, ",", ".")}}%</td></tr>
                                        <tr><td>EU.</td><td>{{number_format(($TOTAL_REKOMENDASI_EU == 0 ? 0 : ($total_SemuaStatus_EU / $TOTAL_REKOMENDASI_EU) * 100), 2, ",", ".")}}%</td></tr>
                                        <tr><td>KRW</td><td>{{number_format(($TOTAL_REKOMENDASI_KRW == 0 ? 0 : ($total_SemuaStatus_KRW / $TOTAL_REKOMENDASI_KRW) * 100), 2, ",", ".")}}%</td></tr>
                                    </table>
                                </th>
                                </tr>
                            </thead>
                        </tbody>
                        
                    </table><!--end /table-->

                </div>
                    
            </div><!--end /tableresponsive-->
        </div>
    </div><!--end card -body-->
</div>

<script>
    
function showDetail(id)
{
    popUp(site_url+"/report-rekap-status-satker/"+id);
}
</script>
<!-- end page content -->