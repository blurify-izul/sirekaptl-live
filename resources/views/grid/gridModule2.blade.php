@extends('template.header')       
@section('content')    <!-- Page Content-->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
<!-- Page-Title -->
<div class="row">
    <div class="col-sm-12">
        <div class="page-title-box">
            <div class="float-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">SIREKAPTL</a></li><!--end nav-item-->
                    <li class="breadcrumb-item"><a href="#">Tindak Lanjut LHP</a></li>
                    <li class="breadcrumb-item active">Module 1 (Update LHP)</li>
                </ol>
            </div>
        </div><!--end page-title-box-->
    </div><!--end col-->
</div>

@if((int) session('user')->user_level === 1)
<div class="row">
    <div class="col-12">
        <ul class="nav nav-tabs">

            
            
            <li class="nav-item">
                <a class="nav-link actives" href="#" aria-current="page"><i class="ti ti-list"></i>&nbsp;Module 1</a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link available" href="{{url('/module2')}}"><i class="ti ti-list"></i>&nbsp;Module 2</a>
            </li>
        </ul>        
    </div><!--end col-->
</div>
@endif
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form action="{{url('/')}}/data-lhp-save" method="POST" enctype="multipart/form-data" id="form-entry">
                    <input type="hidden" name="id" id="id" value="@if(!empty($edit)){{$edit->id}}@endif">
                    @csrf
                    <div class="form-group">
                        <div class="row">
                            <div class="col-lg-12 col-12 mb-2 mb-lg-0">
                                <div class="form-group">
                                    <div class="row">

                                        <div class="col-lg-3 col-3 mb-2 mt-2 mb-lg-0">
                                            <label class="form-label">Nomor Reff IDT:*</label>
                                            <select class="form-control" name="no_reff_idt" id="no_reff_idt" style="width:100%">
                                            </select>
                                        </div>

                                    </div>
                                </div> 
                            </div>                                           
                            
                        </div>
                        
                    </div><!--end form-group-->

                </form>
            </div><!--end card-body-->
        </div><!--end card-->
    </div>


    <div class="col-12">
        <div class="card" id="listLHP">

        </div>
    </div>
</div> <!-- end row -->

<!-- end page content -->
 
<script type="text/javascript" src="{{ asset('assets') }}/js/select2.min.js"></script>
<script>
$('#no_reff_idt').select2({
    placeholder: 'Ketikan No Reff IDT lalu tekan enter',
    minimumInputLength: 4,
    ajax: {
        url: site_url + '/search-noreff',
        dataType: 'json',
        delay: 300,
        data: function(params) {
            return {
                search: params.term
            };
        },
        processResults: function(data) {
            return {
                results: data
            };
        },
        cache: true
    },
    templateResult: function(data) {
        if (data.loading) {
            return data.text;
        }

        return $('<span>').text(data.text);
    },
    templateSelection: function(data) {
        return data.text || data.id;
    }
});


$('#no_reff_idt').on('select2:select', function(e) {
    let no_reff_idt = $(this).val();

    $.ajax({
        url: site_url + '/show-list-2',
        type: 'GET',
        data: {
            _token: '{{ csrf_token() }}',
            no_reff_idt: no_reff_idt
        },
        success: function(response) {
            $("#listLHP").html(response);
        },
        error: function(xhr) {
            console.log(xhr.responseText);
        }
    });
});
</script>

@endsection
