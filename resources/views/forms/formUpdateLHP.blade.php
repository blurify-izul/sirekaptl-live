@extends('template.headerblank')       
@section('content')    <!-- Page Content-->
<div class="page-content-tab page-content-popup">
    <div class="container-fluid">


        <div class="row">
            <div class="col-12 mt-2">
                <ul class="nav nav-tabs">
                    <li class="nav-item">
                        <a class="nav-link actives" href="#"><i class="ti ti-list"></i>&nbsp;Daftar Temuan</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link available" href="#" title="<i class='fa fa-info-circle'></i> Pilih dulu rekomendasi untuk dilakukan update" data-bs-html="true" data-bs-toggle="tooltip" data-bs-placement="bottom"><i class="ti ti-database"></i>&nbsp;List TL Rekomendasi</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link available" href="#"  title="<i class='fa fa-info-circle'></i> Pilih dulu rekomendasi untuk dilakukan update" data-bs-html="true" data-bs-toggle="tooltip" data-bs-placement="bottom"><i class="ti ti-pencil"></i>&nbsp;Form Update TL Rekomendasi</a>
                    </li>
                    
                </ul>        
            </div><!--end col-->
        </div>

        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title"> <i class="fas fa-list font-14 text-blue"></i>  Daftar Temuan LHP Terkait</h5>
                    </div>

                    <div class="card-body"> 
                        <div class="card-header">
                            <div class="card-header-title">
                                <strong>Nomor LHP:</strong><br>
                                {{$data->nomor_lhp}}
                            </div>
                        </div>
                        <div class="card-body">                                
                            <strong> Uraian LHP:</strong><br>
                            {!!$data->description!!}                               
                        </div>
                    </div>
                </div>                  
                    
                <div class="card">    
                    <div class="card-body">
                        <div class="col-lg-12">
                            <div class="accordion accordion-flush" id="accordionFlushExample">
                                @php
                                $jenis = \App\Entity\JenisTemuan::all();
                                $j = 0;
                                @endphp

                                @foreach($jenis as $jns)
                                @php
                                $j++;
                                @endphp
                                <div class="accordion-item">
                                    <h5 class="accordion-header m-0" id="flush-heading{{$j}}">
                                        @php
                                        
                                        if((int) session('user')->user_level === 5)
                                        {
                                            $sqlStmt = "SELECT DISTINCT `ptl_level_1`.`temuan`, `ptl_level_1`.id
                                                        FROM `ptl_level_3`
                                                        join `ptl_level_2` on `ptl_level_2`.`id`=`ptl_level_3`.`id_rekomendasi`
                                                        join `ptl_level_1` on `ptl_level_1`.id=`ptl_level_2`.`id_temuan`
                                                        WHERE `ptl_level_3`.`id_satker`='".session('user')->id_satker."' and `ptl_level_1`.`id_jenis_temuan`='".$jns->id."' and `ptl_level_1`.`id_lhp`='".$id."'";
                                            $temuan = DB::select(DB::raw($sqlStmt)); 
                                        }
                                        else{
                                            $temuan = \App\Entity\Level1::where("id_lhp", $id)->whereRelation("jenis_temuan", "id", "=", $jns->id)->with("lhp")->get();
                                            //dd($temuan);
                                        }    
                                        
                                                                            
                                        @endphp

                                        <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse{{$j}}" aria-expanded="true" aria-controls="flush-collapse{{$j}}">
                                            <i class="ti ti-chevrons-right"></i>&nbsp;Temuan: {{$jns->kode}} ({{count($temuan)}})
                                        </button>
                                    </h5>
                                    <div id="flush-collapse{{$j}}" class="accordion-collapse collapse" aria-labelledby="flush-heading{{$j}}" data-bs-parent="#accordionFlushExample" style="">
                                        <div class="accordion-body">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <ul class="list-group">
                                                        @foreach($temuan as $item)
                                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <a data-bs-toggle="collapse" href="#collapse{{$loop->index+1}}" aria-expanded="true" aria-controls="collapse{{$loop->index+1}}">
                                                                        <span class="badge badge-outline-primary badge-pill">{{$loop->index+1}}</span> {{$item->temuan}}
                                                                    </a>
                                                                </div>
                                                                <div class="col-lg-12 accordion-collapse collapse" id="collapse{{$loop->index+1}}">
                                                                    @php
                                                                    
                                                                    if((int) session('user')->user_level === 5)
                                                                    {
                                                                        $sqlRaw = "SELECT DISTINCT `ptl_level_2`.`id`, `ptl_level_2`.`rekomendasi`, `ptl_level_2`.`tagging_temuan`, `ptl_level_2`.`no_reff_idt`, `ptl_level_2`.`no_reff_lhp`, `ptl_level_2`.`is_setoran`
                                                                                FROM `ptl_level_3`
                                                                                JOIN `ptl_level_2` ON `ptl_level_2`.`id`=`ptl_level_3`.`id_rekomendasi`
                                                                                WHERE `ptl_level_3`.`id_satker`='".session('user')->id_satker."' and `ptl_level_2`.`id_temuan`='".$item->id."'";
                                                                                
                                                                        $rekom = DB::select(DB::raw($sqlRaw));

                                                                        //dd($rekom);
                                                                    
                                                                    }
                                                                    else{
                                                                        $rekom = \App\Entity\Level2::where("id_temuan", $item->id)->orderBy("no_reff_idt", "ASC")->get();
                                                                    }
                                                                    @endphp

                                                                     @foreach($rekom as $rek)
                                                                        @php
                                                                        $raw = "SELECT DISTINCT `status_siptl`, `status_unor` FROM `ptl_dump` WHERE `no_reff_idt`='".$rek->no_reff_idt."'";
                                                                        $stRaw = DB::select(DB::raw($raw))[0];
                                                                        @endphp
                                                                        <div class="card-body">
                                                                            <strong><span class="font-12 text-dark"><i class="ti ti-archive"></i> Rekomendasi Reff. IDT: <span class="text-success">{{$rek->no_reff_idt}}</span>, Sifat: <span class="badge badge-info bg-pink">@if($rek->is_setoran === "ya")INFORMASI KERUGIAN NEGARA @else ADMINISTRASI @endif</span></strong>
                                                                            <span class='badge badge-info bg-pink'>Tagging: {{$rek->tagging_temuan}}</span>
                                                                            <br>
                                                                            {!! $rek->rekomendasi !!}
                                                                            <div>
                                                                                <span class="badge badge-info bg-blue font-14 text-light">Status SIPTL: <strong>{{$stRaw->status_siptl}}</strong></span>
                                                                                <span class="badge badge-info bg-blue font-14 text-light">Status SIMONTI: <strong>{{$stRaw->status_unor}}</strong></span>
                                                                                <span class="badge badge-info bg-dark font-10 text-light">
                                                                                    <div class="float-left">                                   
                                                                                        <div class="dropdown d-inline-block"> 
                                                                                            <a class="dropdown-toggle" id="dLabel1" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                                                                                                <i class="las la-ellipsis-v font-14 text-white"></i> 
                                                                                            </a>
                                                                                            <div class="dropdown-menu dropdown-menu-left" aria-labelledby="dLabel1"> 
                                                                                                @php                                                                                                
                                                                                                    if((int) session('user')->user_level === 5)
                                                                                                    {
                                                                                                        $satker = \App\Entity\Level3::with("satker")->where("id_rekomendasi", $rek->id)->where("id_satker", session('user')->id_satker)->select('id_satker')->distinct()->get();
                                                                                                    }
                                                                                                    else{
                                                                                                        // $satker = \App\Entity\Level3::with("satker")->where("id_rekomendasi", $rek->id)->select('id_satker')->distinct()->get();
                                                                                                        $satker = \App\Entity\Level3::with("satker")->where("id_rekomendasi", $rek->id)->where("id_satker", "!=", "")->select('id_satker')->distinct()->get();
                                                                                                        //dd($satker);
                                                                                                    }
                                                                                                @endphp
                                                                                                
                                                                                                @foreach ($satker as $st)
                                                                                                    <a class="dropdown-item" href="{{url('/list-tl')}}/{{$rek->id}}/{{$st->id_satker}}"><i class="fa fa-check-circle"></i> Update TL: ({{$st->satker->kode}}) {{$st->satker->nama}} </a> 
                                                                                                @endforeach
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </span>
                                                                            </div>                                                                            
                                                                        </div>                                                                        
                                                                        @endforeach
                                                                </div>
                                                            </div>                                                            
                                                        </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach

                                
                            </div>
                        </div>                        
                    </div><!--end card -body-->
                </div>
            </div> 

        </div> <!-- end row -->
    
    </div><!-- container -->

   
</div>
<script src="{{ asset('assets') }}/js/jquery.validate.min.js"></script>
<script src="{{ asset('assets') }}/plugins/tinymce/tinymce.min.js"></script>
<script type="text/javascript">

$(document).ready(function() {
	var errorClass;
    var errorElement;
	$("#form-entry").validate({
        errorClass: "help-inline",
        errorElement: "span",
        highlight:function(element, errorClass, validClass) {
            $(element).parents('.control-group').addClass('error');
            $(element).parents('.control-group').removeClass('success');
        },
        unhighlight: function(element, errorClass, validClass) {
            $(element).parents('.control-group').removeClass('error');
            $(element).parents('.control-group').addClass('success');
        }
    });

    tinymce.init({
        forced_root_block : "",
        selector: '#judul_matriks',
        height: 150,
        content_style: 'body { Roboto,sans-serif; font-size:14px }',
        menubar: false,
        plugins: [
            'lists link charmap print preview' ,
            'code fullscreen',
            'media paste code wordcount'
        ],
        toolbar: 'bold italic | alignleft aligncenter ' +
            'alignright alignjustify | bullist numlist outdent indent',
    });

    tinymce.init({
        forced_root_block : "",
        selector: '#judul_temuan_besar',
        height: 150,
        content_style: 'body { Roboto,sans-serif; font-size:14px }',
        menubar: false,
        plugins: [
            'lists link charmap print preview' ,
            'code fullscreen',
            'media paste code wordcount'
        ],
        toolbar: 'bold italic | alignleft aligncenter ' +
            'alignright alignjustify | bullist numlist outdent indent',
    });
    
});

function browseSatker()
{
    popUp(site_url+"/browse-satker");
}


</script>

<!-- end page content -->

@endsection