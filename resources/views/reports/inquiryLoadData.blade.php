<style>
    .dataTables_wrapper .dataTables_paginate {
    float: right !important;
}
</style>
<div class="card-body mb-0 pb-0 pt-1"> 
    <div class="row pb-2">
        
        <div class="col-md-2 align-self-center">                                                
            <h5 class="mb-0 mt-0">Data Rekomendasi</h5>
            <p class="mt-0 mb-0 font-11 ml-2">Sebanyak : {{count($data)}} data</p>                                                                             
        </div><!--end col-->   <!--end col-->
        
        <div class="col-md-10">
            <table class="table table-sm table-borderless mb-0">                                    
                <tbody>
                    <tr>
                        <td colspan="2"><strong>UNOR:</strong></td>
                        <td><strong>Satker:</strong></td>
                        <td><strong>Status TLRH:</strong></td>
                        <td><strong>Status Satker:</strong></td>
                    </tr>
                    <tr>
                        <td colspan="2">{{$unit_organisasi}}</td>
                        <td>{{$kode_satker_baru}}</td>
                        <td>{{$status_tlrhp}}</td>
                        <td>{{$status_tlsatker}}</td>
                    </tr>
                    <tr>
                        <td><strong>Deskripsi LHP:</strong></td>
                        <td><strong>Judul Temuan:</strong></td>
                        <td><strong>Judul Rekomendasi:</strong></td>
                        <td><strong>Nomor LHP:</strong></td>
                        <td><strong>Nomor Reff IDT:</strong></td>
                    </tr>
                    <tr>
                        <td>{{$judul_matriks}}</td>
                        <td>{{$judul_temuan_besar}}</td>
                        <td>{{$rekomendasi_temuan_besar}}</td>
                        <td>{{$nomor_lhp}}</td>
                        <td>{{$no_reff_idt}}</td>
                    </tr>
                    <tr>
                        <td><strong>Tahun Dari:</strong></td>
                        <td><strong>Tahun Hingga:</strong></td>
                        <td><strong>Jenis Temuan:</strong></td>
                        <td><strong>Sifat Rekomendasi:</strong></td>
                        <td><strong>Tagging Temuan:</strong></td>
                    </tr>
                    <tr>
                        <td>{{$tahun1}}</td>
                        <td>{{$tahun2}}</td>
                        <td>{{$jenis_temuan}}</td>
                        <td>{{$sifat}}</td>
                        <td>{{$tagging_temuan}}</td>
                    </tr>
                </tbody>
            </table>
        </div>                               
    </div><!--end row-->     
    <hr/>
</div>

<div class="card-body mt-0 pt-2">
    <div class="table-responsive">
        <table class="table mb-0 table-bordered report-table data-table table-responsive">
            <thead class="thead-light">
                <tr>  
                    <th nowrap>No.</th>                              
                    <th nowrap>Judul Matriks</th>                                
                    <th nowrap>Nomor LHP</th>                               
                    <th nowrap>Jenis LHP</th>                               
                    <th nowrap>No. Reff IDT</th>                               
                    <th nowrap>Tahun LHP IHPS</th>                               
                    <th nowrap>Judul Temuan Besar</th>                               
                    <th nowrap>Rekomendasi Temuan Besar</th>                               
                    <th nowrap>Unor</th>                               
                    <th nowrap>Satker</th>                               
                    <th nowrap>Prov.</th>                               
                    <th nowrap>Nilai Rekomendasi IDR</th>                               
                    <th nowrap>Nilai Rekomendasi USD</th>                               
                    <th nowrap>Nilai Rekomendasi EUR</th>                               
                    <th nowrap>Nilai Sisa IDR</th>                               
                    <th nowrap>Nilai Sisa USD</th>                               
                    <th nowrap>Nilai Sisa EUR</th>                               
                    <th nowrap>Uraian TL BPK</th>                               
                    <th nowrap>Kekurangan TL BPK</th>                               
                    <th nowrap>Status Tindak Lanjut</th>                               
                    <th nowrap>Sifat Rekomendasi</th>                               
                    <th nowrap>Tagging Temuan</th>                               
                    <th nowrap>Status Posisi Dokumen</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $item)
                <tr>
                    <td>{{$loop->index + 1}}</td>
                    <td style="width:250px !important">{{$item->judul_matriks}}</td>
                    <td>{{$item->nomor_lhp}}</td>
                    <td>{{$item->jenis_lhp}}</td>
                    <td>{{$item->no_reff_idt}}</td>
                    <td>{{$item->tahun_lhp_ips}}</td>
                    <td>{{$item->judul_temuan_besar}}</td>
                    <td>{{$item->rekomendasi_temuan_besar}}</td>
                    <td>{{$item->unit_organisasi}}</td>
                    <td>{{$item->satker_baru}}</td>
                    <td>{{$item->prov}}</td>
                    <td>{{$item->nilai_rekomendasi_idr}}</td>
                    <td>{{$item->nilai_rekomendasi_usd}}</td>
                    <td>{{$item->nilai_rekomendasi_eu}}</td>
                    <td>{{$item->nilai_sisa_idr}}</td>
                    <td>{{$item->nilai_sisa_usd}}</td>
                    <td>{{$item->nilai_sisa_eu}}</td>
                    <td>{{$item->uraian_tl_bpk}}</td>
                    <td>{{$item->kekurangan_tl_bpk}}</td>
                    <td>{{$item->status_tindak_lanjut_satker}}</td>
                    <td>{{$item->sifat_rekomendasi}}</td>
                    <td>{{$item->tagging_temuan}}</td>
                    <td>{{$item->status_posisi_dokumen}}</td>
                </tr>
                @endforeach
                
            </tbody>          
        </table><!--end /table-->
    </div><!--end /tableresponsive-->
</div><!--end card-body-->

<script type="text/javascript" src="{{ asset('assets') }}/plugins/datatables/media/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="{{ asset('assets') }}/plugins/datatables/media/js/dataTables.buttons.min.js"></script> 
<script type="text/javascript" src="{{ asset('assets') }}/js/jszip.min.js"></script>
<script type="text/javascript" src="{{ asset('assets') }}/plugins/datatables/media/js/buttons.html5.min.js"></script>
<script type="text/javascript" src="{{ asset('assets') }}/plugins/datatables/media/js/dataTables.print.min.js"></script>
<script type="text/javascript">

$(document).ready(function() {
    var table = $('.data-table').DataTable({
        "columnDefs": [{ width: 900, targets: 1 }],
        "ordering":true,
        "searching":false,
        "paging":true,
        "info": true,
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
        "aLengthMenu": [[20, 100, 200, -1], [20, 100, 200, "All"]],
    });
});