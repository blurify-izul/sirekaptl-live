@extends('template.headerblank')       
@section('content')    <!-- Page Content-->
<!-- Page-Title -->
<div class="page-content-tab page-content-popup">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card" id="loadTable">

                </div><!--end card-->
            </div> <!-- end col -->
        </div> <!-- end row -->
    </div>
</div>
<script type="text/javascript">

function getMulti(id) {
    let el = window.parent.$(id);
    if (el.length === 0) return ""; // elemen gak ada
    let val = el.val();
    if (!val) return ""; // null / undefined
    if (Array.isArray(val)) return val.join(","); // multiselect
    return val; // single value
}

$(document).ready(function()
{
    //alert(window.parent.$("#judul_matriks").val());
    $.ajax({
        type: 'POST',
        url: site_url+'/report/irisan-get-data',
        headers: {
            'X-CSRF-TOKEN': "{{csrf_token()}}",
        },
        data: { 
            tahun1: window.parent.$("#tahun1").val(),
            tahun2: window.parent.$("#tahun2").val(),
            unit_organisasi: getMulti("#unit_organisasi"),
            //tagging_temuan: window.parent.$("#tagging_temuan").val(),
        },
        success: function(response) {
            $("#loadTable").html(response);
        }
    });
});


</script>

<!-- end page content -->

@endsection