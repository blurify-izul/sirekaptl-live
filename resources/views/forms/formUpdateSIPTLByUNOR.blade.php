@extends('template.headerblank')       
@section('content')    <!-- Page Content-->
<style>
    .accordion-button {
        padding: 5px 5px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .accordion-button::after {
        background-image: url(data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23000444'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e);
        background-size: 12px auto;
        width: 12px;
        height: 12px;
    }

    .list-group-item {
        padding: 0px;
        font-size: 11px;
    }
    .accordion-body {
        padding: 8px;
    }
</style>
<div class="page-content-tab page-content-popup">

    <div class="container-fluid">
       
        <div class="row">
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-lg-3"> 
                        <div class="card">
                            <div class="card-body">
                                <div class="accordion accordion-flush" id="accordionFlush">
                                    @php
                                    $x = 0;
                                    @endphp
                                    @foreach($listUnor as $item)
                                        @php
                                        $x++;
                                        @endphp
                                        <div class="accordion-item">
                                            <h5 class="accordion-header m-0" id="flush-heading1">
                                                <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#flush-{{$x}}" aria-expanded="false" aria-controls="flush-{{$x}}">
                                                    {{$item->nama}}
                                                </button>
                                            </h5>
                                            <div id="flush-{{$x}}" class="accordion-collapse collapse" aria-labelledby="flush-heading{{$x}}" data-bs-parent="#accordionFlush">
                                                <div class="accordion-body">
                                                    <ul class="list-group list-group-flush">
                                                        @php
                                                        $sql = "SELECT DISTINCT `satker`.*, 
                                                            `ptl_level_4`.`id_rekom_satker` from `satker`
                                                            join `ptl_level_3` on `ptl_level_3`.`id_satker`=`satker`.`id`
                                                            join `ptl_level_2` on `ptl_level_2`.`id`=`ptl_level_3`.`id_rekomendasi`
                                                            join `ptl_level_4` on `ptl_level_4`.`id_rekom_satker`=`ptl_level_3`.`id`
                                                            where `satker`.`id_unor`='".$item->id."' and `ptl_level_2`.`id`='".$idRekomendasi."'";
                                                            /*
                                                        $sql = "SELECT DISTINCT `satker`.*, 
                                                                `ptl_level_4`.`id_rekom_satker` from `satker`
                                                                join `ptl_level_3` on `ptl_level_3`.`id_satker`=`satker`.`id`
                                                                join `ptl_level_2` on `ptl_level_2`.`id`=`ptl_level_3`.`id_rekomendasi`
                                                                where `satker`.`id_unor`='".$item->id."'";
                                                                */
                                                        $data = DB::select(DB::raw($sql));
                                                        @endphp
                                                        
                                                        @foreach($data as $dt)
                                                            <li class="list-group-item" style="cursor: pointer" onclick="loadUpdateSIPTL({{$dt->id_rekom_satker}})"><i class="la la-angle-double-right text-info me-2"></i>{{ ucfirst($dt->nama) }}</li>
                                                        @endforeach
                                                    </ul>    
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
    
    
                                </div>                                                                
                            </div><!--end card -body-->
                        </div>
                    </div>
                    <div class="col-lg-9">
                        <div class="card">
                            <div class="card-body" id="div-content"></div>
                        </div>
                    </div>  
                </div>
                                      
                   
            </div> 

        </div> <!-- end row -->
    
    </div><!-- container -->

   
</div>
<script type="text/javascript">
function loadUpdateSIPTL(idRekomSatker)
{
    $.ajax({
        type: 'GET', 
        url : site_url+"/load-update-siptl/"+idRekomSatker, 
        success : function (data) {
            $("#div-content").html(data);
        }
    });
}
   
</script>
<!-- end page content -->

@endsection