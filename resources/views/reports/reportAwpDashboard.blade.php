@extends('template.headerblank')       
@section('content')    <!-- Page Content-->
<!-- Page-Title -->

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
            </div>                    
            <div class="card-body">
                
            </div><!--end card-body-->
        </div><!--end card-->
    </div> <!-- end col -->
</div> <!-- end row -->  

<script type="text/javascript" language="javascript" src="{{ asset('assets') }}/plugins/datatables/media/js/jquery.dataTables.js" defer></script>
<script type="text/javascript">
$(document).ready(function() {
    $('#display_report').click(function(){
        popUp(site_url+"/report/survey-score/load-data");
    });
});
</script>

<!-- end page content -->

@endsection