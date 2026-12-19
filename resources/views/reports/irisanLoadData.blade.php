<style>
    .dataTables_wrapper .dataTables_paginate {
    float: right !important;
}
</style>
<div class="card-body mb-0 pb-0 pt-1"> 
    <div class="row pb-2">
        
        <div class="col-md-12 align-self-center">                                                
            <h5 class="mb-0 mt-0">Laporan Jumlah Rekomendasi Tunggal dan Irisan</h5>
        </div><!--end col-->   <!--end col-->
                                     
    </div><!--end row-->     
    <hr/>
</div>

<div class="card-body mt-0 pt-2">
    <div class="table-responsive">
        <table class="table mb-0 table-bordered report-table data-table table-responsive"> 
            <thead class="thead-light">
                <tr>
                    <th rowspan="4">No</th>
                    <th rowspan="4" style="max-width: 150px">Uraian</th>
                    <th rowspan="4">Jumlah Temuan</th>
                    <th rowspan="4">Jumlah Rekomendasi</th>
                    <th colspan="{{count($unor)*2+3}}" class="text-center">Jumlah Rekomendasi</th>
                </tr>
                <tr>
                    <th rowspan="2" colspan="2" class="text-center">Tingkat Kementerian</th>
                    <th colspan="{{count($unor)*2+1}}" class="text-center">Tingkat Unor</th>
                </th>
                <tr>
                    @for($x = 0; $x < count($unor); $x++)
                        <th colspan="2" class="text-center">{{$unor[$x]}}</th>
                    @endfor
                    <th rowspan="2" class="text-center">Total</th>
                </tr>                    
                <tr>
                    <th>Selesai</th>
                    <th>Belum Selesai</th>
                    @for($x = 0; $x < count($unor); $x++)
                        <th>Selesai</th>
                        <th>Belum Selesai</th>
                    @endfor
                </tr>
                <tr>
                    <th>1</th>
                    <th>2</th>
                    <th>3</th>
                    <th>4</th>
                    <th>5</th>
                    <th>6</th>
                    @php $hingga = 7 + count($unor)*2; @endphp
                    @for($x = 7; $x < $hingga; $x++)
                        <th>{{$x}}</th>
                    @endfor
                    <th>{{$hingga}}</th>
                </tr>
            </thead>   

            <tbody>
                @php
                $total_selesai_unor = [];
                $total_belum_selesai_unor = [];

                for($x = 0; $x < count($unor); $x++) {
                    $total_selesai_unor[$x] = 0;
                    $total_belum_selesai_unor[$x] = 0;
                }
                @endphp

                @php
                $total_temuan = 0;
                $total_rekomendasi = 0;
                $kementerian_selesai = 0;
                $kementerian_belum_selesai = 0;
                $selesai = 0;
                $all_selesai = 0;

                /*
                for($x = 0; $x < count($unor); $x++)
                {
                    $total_selesai_num = "total_selesai_".$unor[$x];
                    $total_belum_selesai_num = "total_belum_selesai_".$unor[$x];
                }
                    */

                @endphp
                
                @foreach ($data as $item)       

                    <tr>
                        <td>{{$loop->index + 1}}</td>
                        <td>{{$item->nama_rekomendasi}}</td>
                        @if($loop->index + 1 == 1)
                        <td class="text-end" rowspan="2">{{$item->total_temuan}}</td>
                        @endif
                        <td class="text-end">{{$item->total_rekomendasi}}</td>
                        <td class="text-end">{{$item->kementerian_selesai}}</td>
                        <td class="text-end">{{$item->kementerian_belum_selesai}}</td>

                        @php
                        $selesai+=$item->kementerian_selesai+$item->kementerian_belum_selesai;
                        for($x = 0; $x < count($unor); $x++)
                        {
                            $total_selesai = "total_selesai_".$unor[$x];
                            

                            echo "<td class='text-end'>".$item->$total_selesai."</td>";
                            $total_belum_selesai = "total_belum_selesai_".$unor[$x];                           
                            
                            echo "<td class='text-end'>".$item->$total_belum_selesai."</td>";
                            $selesai+= $item->$total_selesai+$item->$total_belum_selesai;
                            /*
                            $$total_selesai_num = $item->$total_selesai + $$total_selesai_num;
                            $$total_belum_selesai_num = $item->$total_belum_selesai + $$total_belum_selesai_num;                    
                            */

                            $total_selesai_unor[$x] += $item->$total_selesai;
                            $total_belum_selesai_unor[$x] += $item->$total_belum_selesai;
                        }
                        @endphp
                        <td>{{$selesai}}</td>
                        @php
                        $all_selesai+=$selesai; 
                        $selesai = 0;
                        @endphp
                    </tr>
                    @php
                    $total_temuan = $item->total_temuan;
                    $total_rekomendasi = $item->total_rekomendasi + $total_rekomendasi;
                    $kementerian_selesai = $item->kementerian_selesai + $kementerian_selesai;
                    $kementerian_belum_selesai = $item->kementerian_belum_selesai + $kementerian_belum_selesai;
                    @endphp

                @endforeach
                <tr>
                    <td>&nbsp;</td>
                    <td class="text-end">TOTAL</td>
                    <td class="text-end">{{$total_temuan}}</td>
                    <td class="text-end">{{$total_rekomendasi}}</td>
                    <td class="text-end">{{$kementerian_selesai}}</td>
                    <td class="text-end">{{$kementerian_belum_selesai}}</td>

                    @php
                    for($x = 0; $x < count($unor); $x++)
                    {
                        echo "<td class='text-end'>".$total_selesai_unor[$x]."</td>";
                        echo "<td class='text-end'>".$total_belum_selesai_unor[$x]."</td>";
                    }
                    @endphp

                    
                    <td>{{$all_selesai}}</td>
                </tr>
                
            </tbody>  
        </table>

    </div><!--end /tableresponsive-->
</div><!--end card-body-->

<script type="text/javascript" src="{{ asset('assets') }}/plugins/datatables/media/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="{{ asset('assets') }}/plugins/datatables/media/js/dataTables.buttons.min.js"></script> 
<script type="text/javascript" src="{{ asset('assets') }}/js/jszip.min.js"></script>
<script type="text/javascript" src="{{ asset('assets') }}/plugins/datatables/media/js/buttons.html5.min.js"></script>
<script type="text/javascript" src="{{ asset('assets') }}/plugins/datatables/media/js/dataTables.print.min.js"></script>
<script type="text/javascript">

$(document).ready(function() {
    $.fn.dataTable.ext.errMode = 'none';

    var table = $('.data-table').DataTable({
        "columnDefs": [{ width: 900, targets: 1 }],
        "ordering":false,
        "searching":false,
        "paging":false,
        "info": false,
        dom: 'Blfrtip',
        buttons: [
            {
                extend: "excelHtml5",
                text: "<i class='fa fa-file-excel'></i>&nbsp;Excel",
            },
            {
                extend: "print",
                text: "<i class='fa fa-print'></i>&nbsp;Print",
            }     
        ],
        
    });
});