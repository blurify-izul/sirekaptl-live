@extends('template.header')       
@section('content')    <!-- Page Content-->
<link href="{{ asset('assets') }}/css/jquery.passwordRequirements.css" rel="stylesheet" type="text/css" />
<!-- Page-Title -->
<div class="row">
    <div class="col-sm-12">
        <div class="page-title-box">
            <div class="float-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">MONEV</a>
                    </li><!--end nav-item-->
                    <li class="breadcrumb-item"><a href="#">Utilitas</a>
                    </li><!--end nav-item-->
                    <li class="breadcrumb-item active">Backup Database</li>
                </ol>
            </div>
        </div><!--end page-title-box-->
    </div><!--end col-->
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <div class="col-lg-12">
                    <div class="button-items"> 
                        <button class="btn btn-primary" id="tombolBackup" type="button"><i class="fa fa-database"></i>&nbsp;Backup DB</button>
                    </div>
                </div>

            </div><!--end card-body-->
        </div><!--end card-->
    </div> <!-- end col -->
</div> <!-- end row -->

<script src="{{ asset('assets') }}/js/jquery.validate.min.js"></script>
<script src="{{ asset('assets') }}/js/PassRequirements.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    $('#tombolBackup').on('click', function () {
        Confirm("Anda akan membackup semua data pada database, apakah anda yakin?", site_url+"/db-backup/");
    });
});



</script>

<!-- end page content -->

@endsection