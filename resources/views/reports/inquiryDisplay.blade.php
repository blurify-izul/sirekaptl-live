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
        url: site_url+'/report/inquiry-get-data',
        headers: {
            'X-CSRF-TOKEN': "{{csrf_token()}}",
        },
        data: { 
            judul_matriks: window.parent.$("#judul_matriks").val(),
            judul_temuan_besar: window.parent.$("#judul_temuan_besar").val(),
            rekomendasi_temuan_besar: window.parent.$("#rekomendasi_temuan_besar").val(),
            nomor_lhp: window.parent.$("#nomor_lhp").val().join(","),
            no_reff_idt: window.parent.$("#no_reff_idt").val(),
            judul_matriks: window.parent.$("#judul_matriks").val(),
            judul_temuan_besar: window.parent.$("#judul_temuan_besar").val(),
            tahun1: window.parent.$("#tahun1").val(),
            tahun2: window.parent.$("#tahun2").val(),
            jenis_temuan: window.parent.$("#jenis_temuan").val().join(","),
            sifat: window.parent.$("#sifat").val(),
            tagging_temuan: window.parent.$("#tagging_temuan").val().join(","),
            unit_organisasi: getMulti("#unit_organisasi"),
            kode_satker_baru: getMulti("#kode_satker_baru"),
            status_tlrhp: window.parent.$("#status_tlrhp").val().join(","),
            status_tlsatker: window.parent.$("#status_tlsatker").val().join(","),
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