@extends('template.headerblank')       
@section('content')    <!-- Page Content-->
<div class="page-content-tab page-content-popup">

    <div class="container-fluid">
       

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h6 class="page-title text-small"><i class="ti ti-report-analytics"></i> Laporan Detail Kegiatan Substansif</h6>
                    </div><!--end card-header-->
                    <div class="card-body">

                        <div class="col-lg-12">                        
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-lg-12 col-12 mb-2 mb-lg-0">
                                        <div class="form-group">
                                            <div class="row">

                                                <div class="col-lg-12 col-12 mb-1 mb-lg-0">
                                                    <div class="col-lg-4 col-4 mb-2">
                                                        <label class="form-label">Tanggal Enri:</label><br/>
                                                        {{date_format(date_create($edit->tgl_entri), "d/m/Y")}}
                                                    </div>
                                                </div>
                                                
                                                <div class="col-lg-12 col-12 mb-1 mb-lg-0">
                                                    <div class="col-lg-4 col-4 mb-1 mb-lg-0">
                                                        <label for="projectName" class="form-label">Description:</label>
                                                        {!! $edit->description !!}
                                                    </div>
                                                </div>
                                                
                                                <div class="col-lg-12 col-12 mb-1 mb-lg-0">
                                                    <label for="projectName" class="form-label">Kegiatan Substansif:*</label>
                                                    <table class="table table-bordered table-sm">
                                                        <thead class="thead-light">
                                                            <tr>
                                                                <th>Kategori</th>
                                                                <th>Tahapan</th>
                                                                <th>Bobot</th>
                                                                <th>Memenuhi</th>
                                                                <th>Upload Dokumen Pendukung (optional)</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="listBobotRow">                                                                    
                                                        </tbody>
                                                        <tfoot class="thead-light">
                                                            <tr>
                                                                <th colspan="3" class="text-end">
                                                                    TOTAL
                                                                </th>
                                                                <th>
                                                                   <span id="total_prosen_info">@if(!empty($edit)){{$edit->total_progress}}%@endif</span> 
                                                                </th>
                                                                <th></th>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                    <input type="hidden" name="total_row" id="total_row" >
                                                    <input type="hidden" name="total_progress" id="total_progress">
                                                </div>
                                                
                                            </div>
                                        </div> 
                                    </div>                                           
                                    
                                </div>
                                
                            </div><!--end form-group-->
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

function calcProsen()
{
    let totalRow = parseInt($("#total_row").val());
    let totalProsen = 0;
    for(let x = 1; x <= totalRow; x++)
    {
        let bobot_prosen_real = "bobot_prosen_real"+x;
        if($('#'+bobot_prosen_real).is(':checked')) { 
            totalProsen = totalProsen + parseInt($('#'+bobot_prosen_real).val());
        }
    }
    $("#total_prosen_info").html(totalProsen+"%");
    $("#total_progress").val(totalProsen);
}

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

    reloadList('{{$id_kontrak}}', {{$id}});
    calcProsen();
});


function attachFile(event, number)
{
    if (event.target.files[0])
    {
        //let number = $(this).data("number");
        let spanName = "span_file_"+number;
        let bobot_prosen_real = "bobot_prosen_real"+number;
        $("#"+bobot_prosen_real).attr("checked", true);
        $("#"+spanName).html("<span style='color:green'>"+event.target.files[0].name+"</span>");
        calcProsen();
    }
}

function reloadList(id_kontrak, id)
{
    let urlLoad = site_url +"/kegiatan-substantif-listbobot/"+id_kontrak;
    if(parseInt(id) > 0)
    {
        urlLoad = site_url +"/kegiatan-substantif-listbobot/"+id_kontrak+"/"+id;
    }
    let elm = $("#listBobotRow");
    let trElm = "";
    $.ajax({
        type: "GET",
        url: urlLoad,
        dataType: 'JSON',
        success: function(res){   
            if(res){
                let x = 0;
                elm.empty();
                //elm.append("<option value=''>"+pilihText+"</option>");
                $.each(res, function(dt,row){
                    x++;
                    let showBobot = "";
                    if(x === 1)
                    {
                        showBobot = row.kelompok_tahapan+" ("+row.bobot_prosen_kelompok+"%)";
                    }

                    let shoUploadedFile = "Anda belum memilih file";
                    if(row.uploaded_file !=='')
                    {
                        shoUploadedFile = "<a href='{{ asset('assets') }}/file_kontrak/"+row.uploaded_file+"'><span style='color: green'>"+row.uploaded_file+"</span> <i class='fa fa-download'></a>";
                    }

                    let checked = "";
                    let statusPenuh = "Belum";
                    if(parseInt(row.bobot_prosen_real) > 0)
                    {
                        checked = "checked";
                        statusPenuh = "Ya";
                    }

                    trElm = "<tr>"+
                                "<td>"+
                                    showBobot+
                                "</td>"+
                                "<td>"+x+". "+row.tahapan+"</td>"+
                                "<td>"+row.bobot_prosen_tahapan+"%</td>"+
                                "<td>"+
                                    "<div class='form-check form-switch form-switch-success'>"+
                                        "<input class='form-check-input check-bobot' disabled type='checkbox' onchange='calcProsen()' name='bobot_prosen_real"+x+"' id='bobot_prosen_real"+x+"' value='"+row.bobot_prosen_tahapan+"' "+checked+">"+
                                        "<label class='form-check-label' for='bobot_prosen_real"+x+"'>"+statusPenuh+"</label>"+
                                    "</div>"+
                                "</td>"+
                                "<td>"+
                                    "<label for='file_pendukung"+x+"' id='label_file_pendukung"+x+"'><i class='ti ti-upload'></i> "+row.nama_dokumen_pendukung+"<br/>"+
                                        "<span class='font-11' id='span_file_"+x+"'>"+
                                            shoUploadedFile+
                                        "</span>"+
                                    "</label>"+
                                    "</td>"+
                            "</tr>";
                    elm.append(trElm);
                });
                $("#total_row").val(x);
                calcProsen();
            }
        }
    });
}


</script>

<!-- end page content -->

@endsection