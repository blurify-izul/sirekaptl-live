
@extends('template.headerblank2')       
@section('content') 
<div class="page-content-tab page-content-popup">

    <div class="container-fluid">
        <div class="card-body mb-0 pb-0 pt-1"> 
            <div class="row pb-2">
                
                <div class="col-md-2 align-self-center">                                                
                    <h5 class="mb-0 mt-0">Data Status TL</h5>
                </div><!--end col-->   <!--end col-->
                                            
            </div><!--end row-->     
            <hr/>
        </div>

        <div class="card-body mt-0 pt-2">
            <div class="table-responsive">
                <table class="table mb-0 table-bordered report-table data-table table-responsive">
                    <thead class="thead-light">
                        <tr>  
                            <th nowrap>No.</th>                              
                            <th nowrap>Nomor LHP</th>                               
                            <th nowrap>Deskripsi</th>                               
                            <th nowrap>Jenis LHP</th>                               
                            <th nowrap>No. Reff IDT</th>                               
                            <th nowrap>Tahun LHP IHPS</th>                               
                            <th nowrap>Judul Temuan Besar</th>                               
                            <th nowrap>Rekomendasi Temuan Besar</th>                               
                            <th nowrap>Unor</th>                               
                            <th nowrap>Satker</th>                             
                            <th nowrap>Status Validasi</th>                      
                            <th nowrap>Catatan Validasi</th>                            
                            <th nowrap>Tgl Validasi</th>                              
                            <th nowrap>Status Verifikasi</th>                          
                            <th nowrap>Catatan Verifikasi</th>                           
                            <th nowrap>Tgl Verifikasi</th>                                 
                            <th nowrap>Catatan Belum Memadai</th>                                                           
                            <th nowrap>Uraian TL</th>                               
                            
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $item)
                        <tr>
                            <td>{{$loop->index + 1}}</td>
                            <td>{{$item->nomor_lhp}}</td>
                            <td style="width:250px !important">{{$item->judul_matriks}}</td>
                            <td>{{$item->jenis_lhp}}</td>
                            <td>{{$item->no_reff_idt}}</td>
                            <td>{{$item->tahun_lhp_ips}}</td>
                            <td>{{$item->judul_temuan_besar}}</td>
                            <td>{{$item->rekomendasi_temuan_besar}}</td>
                            <td>{{$item->unit_organisasi}}</td>
                            <td>{{$item->satker_baru}}</td>
                            <td>{{$item->status_uki}}</td>
                            <td>{{$item->catatan_uki}}</td>
                            <td>{{$item->tanggal_validasi_uki}}</td>
                            <td>{{$item->status_itjen}}</td>
                            <td>{{$item->catatan_itjen}}</td>
                            <td>{{$item->tanggal_verifikasi_itjen}}</td>
                            <td>&nbsp;</td>
                            <td>{{$item->uraian_tl_bpk}}</td>                            
                        </tr>
                        @endforeach
                        
                    </tbody>          
                </table><!--end /table-->
            </div><!--end /tableresponsive-->
        </div><!--end card-body-->
    </div>
</div>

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
            }  
        ],
        "aLengthMenu": [[10, 100, 200, -1], [10, 100, 200, "All"]],
    });
});
</script>
@endsection