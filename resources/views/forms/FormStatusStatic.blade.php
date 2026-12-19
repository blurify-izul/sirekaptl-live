@extends('template.header')       
@section('content')    <!-- Page Content-->
<!-- Page-Title -->
<div class="row">
    <div class="col-sm-12">
        <div class="page-title-box">
            <div class="float-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">SIREKAPTL</a>
                    </li><!--end nav-item-->
                    <li class="breadcrumb-item active">STATUS TL</li>
                </ol>
            </div>
        </div><!--end page-title-box-->
    </div><!--end col-->
</div>

<div class="row">
    <div class="col-12">
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/status-tl')}}"><i class="ti ti-table"></i>&nbsp;Status TL</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/jenis-lhp')}}"><i class="ti ti-table"></i>&nbsp;Jenis LHP</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/jenis-temuan')}}"><i class="ti ti-table"></i>&nbsp;Jenis Temuan</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/tagging-temuan')}}"><i class="ti ti-table"></i>&nbsp;Tagging Temuan</a>
            </li>            
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/itjen')}}"><i class="ti ti-table"></i>&nbsp;ITJEN</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/unor')}}"><i class="ti ti-table"></i>&nbsp;UNOR</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/satker')}}"><i class="ti ti-table"></i>&nbsp;SATKER</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="#"><i class="ti ti-table"></i>&nbsp;Jabatan</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/lokasi')}}"><i class="ti ti-table"></i>&nbsp;Lokasi/Wilayah</a>
            </li>
            <li class="nav-item">
                <a class="nav-link available" href="#"><i class="ti ti-table"></i>&nbsp;Bank</a>
            </li>
            <li class="nav-item">
                <a class="nav-link actives" href="#"><i class="ti ti-table"></i>&nbsp;Status Statis</a>
            </li>
        </ul>        
    </div><!--end col-->
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive-sm">                    
                    <form action="{{url('/')}}/static-status-save" method="POST" enctype="multipart/form-data" id="form-entry">
                        <input type="hidden" name="id" id="id" value="@if(!empty($edit)){{$edit->id}}@endif">
                        @csrf
                        <div class="form-group">
                            <div class="row">
                                <div class="col-lg-12 col-12 mb-2 mb-lg-0">
                                    <div class="form-group">
                                        <div class="row">
                                                <div class="col-lg-1 col-1 mb-2 mt-2 mb-lg-0">
                                                    Jenis
                                                </div>

                                                <div class="col-lg-1 col-1 mb-2 mt-2 mb-lg-0">
                                                    Jumlah
                                                </div>                                                        
                                                
                                                <div class="col-lg-2 col-2 mb-2 mt-2 mb-lg-0">
                                                    Persentase
                                                </div>

                                                <div class="col-lg-3 col-3 mb-2 mt-2 mb-lg-0">
                                                    Nilai Rekomendasi (IDR)                                                    
                                                </div>                                                        

                                                <div class="col-lg-3 col-3 mb-2 mt-2 mb-lg-0">
                                                    Nilai Rekomendasi (USD)
                                                </div>                                                        

                                                <div class="col-lg-2 col-2 mb-2 mt-2 mb-lg-0">
                                                    Nilai Rekomendasi (EU)
                                                </div>
                                            @php
                                            $x = 0;   
                                            @endphp
                                            @foreach ($data as $edit)
                                                @php
                                                $x++;   
                                                @endphp
                                                <input type="hidden" id="id{{$x}}" name="id{{$x}}" value="{{$edit->id}}">
                                                
                                                <div class="col-lg-1 col-1 mb-2 mt-2 mb-lg-0">
                                                    <input type="text" class="form-control" value="@if(!empty($edit)){{$edit->jenis}}@endif" name="jenis{{$x}}" id="jenis{{$x}}" placeholder="@if(!empty($edit)){{$edit->jenis}}@endif" required>
                                                </div>

                                                <div class="col-lg-1 col-1 mb-2 mt-2 mb-lg-0">
                                                    <input type="number" class="form-control" value="@if(!empty($edit)){{$edit->jml}}@endif" name="jml{{$x}}" id="jml{{$x}}" placeholder="@if(!empty($edit)){{$edit->jml}}@endif" required>
                                                </div>                                                        
                                                
                                                <div class="col-lg-2 col-2 mb-2 mt-2 mb-lg-0">
                                                    <div class="input-group">
                                                        <input type="number" class="form-control" value="@if(!empty($edit)){{$edit->persen}}@endif" name="persen{{$x}}" id="persen{{$x}}" placeholder="@if(!empty($edit)){{$edit->jml}}@endif" required  aria-describedby="button-addon1">
                                                        <button class="btn btn-secondary" type="button" id="button-addon1">%</button>
                                                    </div>
                                                </div>

                                                <div class="col-lg-3 col-3 mb-2 mt-2 mb-lg-0">
                                                    <div class="input-group">
                                                        <input type="number" class="form-control" value="@if(!empty($edit)){{$edit->persen}}@endif" name="idr{{$x}}" id="idr{{$x}}" placeholder="@if(!empty($edit)){{$edit->idr}}@endif" required>
                                                        <button class="btn btn-secondary" type="button">Rp.</button>
                                                    </div>
                                                </div>                                                        

                                                <div class="col-lg-3 col-3 mb-2 mt-2 mb-lg-0">
                                                    <div class="input-group">
                                                        <input type="number" class="form-control" value="@if(!empty($edit)){{$edit->usd}}@endif" name="usd{{$x}}" id="usd{{$x}}" placeholder="@if(!empty($edit)){{$edit->usd}}@endif" required>
                                                        <button class="btn btn-secondary" type="button">$</button>
                                                    </div>
                                                </div>                                                        

                                                <div class="col-lg-2 col-2 mb-2 mt-2 mb-lg-0">
                                                    <div class="input-group">
                                                        <input type="number" class="form-control" value="@if(!empty($edit)){{$edit->euro}}@endif" name="euro{{$x}}" id="euro{{$x}}" placeholder="@if(!empty($edit)){{$edit->euro}}@endif" required>
                                                        <button class="btn btn-secondary" type="button">&euro;</button>
                                                    </div>
                                                </div>
                                            @endforeach
                                            <input type="hidden" id="total" name="total" value="{{$x}}">
                                        </div>
                                    </div> 
                                    
                                    <div class="button-items"> 
                                        <button class="btn btn-primary btn-sm" type="submit"><i class="fa fa-save"></i>&nbsp;Save</button>
                                        <button class="btn btn-secondary btn-sm" onclick="window.parent.$('#modal-iframe').iziModal('close');" type="button"><i class="fa fa-times-circle"></i>&nbsp;Cancel</button>
                                    </div>
                                </div>                                           
                                
                            </div>
                            
                        </div><!--end form-group-->

                    </form>
                                <!--end /table-->
                </div><!--end /tableresponsive-->
            </div><!--end card-body-->
        </div><!--end card-->
    </div> <!-- end col -->
</div> <!-- end row -->

<!-- end page content -->

@endsection