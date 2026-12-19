const pageTitle = document.querySelector('title').textContent.trim();
const appMeta = document.querySelector('#appMeta');

const logoPath = appMeta.dataset.logoPath;
const authCheckUrl = appMeta.dataset.authCheckUrl;
const loginUrl = appMeta.dataset.loginUrl;
const checkInboxUrl = appMeta.dataset.checkInboxUrl;
const userType =  appMeta.dataset.userType;


const flashMsg = document.body.dataset.flashMsg;
const flashStatus = document.body.dataset.flashStatus;


function checkSession()
{
    var output = true;
    $.ajax({
        url: site_url+"/check-session",
        dataType: "json",
        type: "GET",
        async: false,
        success: function (data) {
            if(data == 0)
            {
                output = false;
            }
        }
    }); 
    return output;
}

function showNotif(type, notification) {
    var textColor = "green";
    var icon = "<i class='fa fa-check-circle' style='color:green'></i>&nbsp;";
    if(type == "success")
    {
        textColor = "green"; 
        icon = "<i class='fa fa-check-circle' style='color:green'></i>&nbsp;";
    }
    else if(type == "warning")
    {
        textColor = "#ffa500"
        icon = "<i class='fa fa-bell' style='color:#ffa500'></i>&nbsp;";   
    }
    else if(type == "error")
    {
        textColor = "red";   
        icon = "<i class='fa fa-exclamation-triangle' style='color:red'></i>&nbsp;";
    }
    $("#notification-type").css("color", textColor);
    $("#notify-body").html(icon+" "+notification);
    $("#notification-popup").show();
    $("#notification-popup").animate({opacity: 1}, 500);

    setTimeout(function(){         
        $("#notification-popup").animate({opacity: 0}, 500);
        setTimeout(function(){
            $("#notification-popup").hide();     
        }, 500)
    }, 3000);
}

function popUp(url, width, height) {

  // ============================================================
  // CHECK SESSION SEBELUM MEMBUKA POPUP
  // ============================================================

  $.ajax({
    url: authCheckUrl,
    type: "GET",
    dataType: "json",
    cache: false,

    success: function (response) {

      // Session masih aktif
      if (response.authenticated) {

        openPopUp(url, width, height);

      } else {

        // Session sudah habis
        window.location.href = loginUrl;

      }

    },

    error: function (xhr) {

      // Session expired / CSRF / unauthorized
      if (xhr.status === 401 || xhr.status === 419) {

        window.location.href = loginUrl;

      }

    }

  });

}


/* ============================================================
   POPUP EXISTING
   Logic lama dipindahkan ke sini tanpa diubah
============================================================ */

function openPopUp(url, width, height) {

  var widthSize = width;
  var heightSize = height;

  if (width == null) {
    if (
      window.parent.$(".iziModal-iframe").length &&
      window.parent.$(".iziModal-iframe").width() > 0
    ) {
      widthSize =
        window.parent.$(".iziModal-iframe").width() -
        (window.parent.$(".iziModal-iframe").width() * 7) / 100;
    } else {
      widthSize =
        $(parent.window).width() - ($(parent.window).width() * 5) / 100;
    }
  }

  if (height == null) {
    if (
      window.parent.$(".iziModal-iframe").length &&
      window.parent.$(".iziModal-iframe").width() > 0
    ) {
      heightSize =
        window.parent.$(".iziModal-iframe").height() -
        (window.parent.$(".iziModal-iframe").height() * 15) / 100;
    } else {
      heightSize =
        $(parent.window).height() - ($(parent.window).height() * 12) / 100;
    }
  }

  $("#modal-iframe").iziModal("destroy");

  $("#modal-iframe").iziModal({
    iframe: true,
    iframeHeight: heightSize,
    width: widthSize,
    iframeURL: url,
    fullscreen: true,
    closeButton: true,
    radius: 0,
    headerColor: "#ededed",
    background: "#fff",
    padding: "0px",
    focusInput: true,
    arrowKeys: true,
    navigateCaption: true,
    transitionIn: "fadeInDown",
    transitionOut: "fadeOutDown",

    title: `<span style="display:inline-flex; align-items:center; gap:6px;">
              <img src="${logoPath}" alt="logo" style="height:18px;">
              <span style="margin-top:1px">Loading...</span>
            </span>`,

    onOpened: function (modal) {

      const iframe = modal.$element.find("iframe")[0];

      const pageTitle = iframe.contentWindow.document
        .querySelector('title')
        .textContent
        .trim();

      modal.$element.iziModal(
        "setTitle",
        `<span style="display:inline-flex; align-items:center; gap:6px;">
          <img src="${logoPath}" alt="logo" style="height:18px;">
          <span style="margin-top:1px">${pageTitle}</span>
        </span>`
      );

    },

  });

  $("#modal-iframe").iziModal("open");
}

/*
function popUp(url, width, height) {
  var widthSize = width;
  var heightSize = height;

  if (width == null) {
    if (
      window.parent.$(".iziModal-iframe").length &&
      window.parent.$(".iziModal-iframe").width() > 0
    ) {
      widthSize =
        window.parent.$(".iziModal-iframe").width() -
        (window.parent.$(".iziModal-iframe").width() * 7) / 100;
    } else {
      widthSize =
        $(parent.window).width() - ($(parent.window).width() * 5) / 100;
    }
  }
  if (height == null) {
    if (
      window.parent.$(".iziModal-iframe").length &&
      window.parent.$(".iziModal-iframe").width() > 0
    ) {
      heightSize =
        window.parent.$(".iziModal-iframe").height() -
        (window.parent.$(".iziModal-iframe").height() * 15) / 100;
    } else {
      heightSize =
        $(parent.window).height() - ($(parent.window).height() * 12) / 100;
    }
  }

  $("#modal-iframe").iziModal("destroy");
  $("#modal-iframe").iziModal({
        iframe: true,
        iframeHeight: heightSize,
        width: widthSize,
        iframeURL: url,
        fullscreen: true,
        closeButton: true,
        radius: 0,
        headerColor: "#ededed",
        background: "#fff",
        padding: "0px",
        focusInput: true,
        arrowKeys: true,
        navigateCaption: true,
        transitionIn: "fadeInDown",
        transitionOut: "fadeOutDown",
        title: `<span style="display:inline-flex; align-items:center; gap:6px;"><img src="${logoPath}" alt="logo" style="height:18px;"><span style="margin-top:1px">Loading...</span></span>`,
        onOpened: function (modal) {
            const iframe = modal.$element.find("iframe")[0];
            const pageTitle = iframe.contentWindow.document.querySelector('title').textContent.trim();

            modal.$element.iziModal(
                "setTitle", `<span style="display:inline-flex; align-items:center; gap:6px;"><img src="${logoPath}" alt="logo" style="height:18px;"><span style="margin-top:1px">${pageTitle}</span></span>`
            );
        },
  });
  $("#modal-iframe").iziModal("open");
}
*/

// 🔥 Listener global: nerima title dari child iframe
function isModalMessage(event) {
  if (event.origin !== window.location.origin || !event.source) return false;
  return Array.from(document.querySelectorAll('#modal-iframe iframe'))
    .some(frame => frame.contentWindow === event.source);
}

window.addEventListener("message", (event) => {
  if (!isModalMessage(event) || event.data?.type !== "iframe-title") return;
  if (typeof event.data.title !== "string") return;

  const title = document.createElement("span");
  title.textContent = event.data.title;
  $("#modal-iframe").iziModal("setTitle", title.outerHTML);
});

function logout()
{
    bootbox.confirm({
		title: `<span style="display:inline-flex; align-items:center; gap:6px;"><img src="${logoPath}" alt="logo" style="height:18px;"><span style="margin-top:1px">Attention please!</span></span>`,
		message: "<div><i class='ti ti-alert-triangle' style='font-size:20px; color:#005ba3'></i> <span style='position: absolute;top: 16px; left: 43px;'>Are you sure?</span><div>",
		buttons: {
			cancel: {
				label: '<i class="icon-off"></i> Cancel',
				className: 'btn-mini'
			},
			confirm: {
				label: '<i class="icon-check"></i> Confirm',
				className: 'btn-mini btn-inverse'
			}
		},
		callback: function (result) {
			if(result) {
                event.preventDefault();
                document.getElementById('logout-form').submit();	
			}
		}
  });
}

function ConfirmCallback(text, callBackMethod, CancelMethod)
{
    bootbox.confirm({
		title: `<span style="display:inline-flex; align-items:center; gap:6px;"><img src="${logoPath}" alt="logo" style="height:18px;"><span style="margin-top:1px">Attention please!</span></span>`,
		message: "<div><i class='ti ti-alert-triangle' style='font-size:20px; color:#005ba3'></i> <span style='position: absolute;top: 16px; left: 43px;'>"+text+"</span><div>",
		buttons: {
			cancel: {
				label: '<i class="icon-off"></i> Cancel',
				className: 'btn-mini'
			},
			confirm: {
				label: '<i class="icon-check"></i> Confirm',
				className: 'btn-mini btn-inverse'
			}
		},
		callback: function (result) {

            if (result) {

                if (typeof callBackMethod === "function") {
                    callBackMethod();
                }

            } else {

                if (typeof CancelMethod === "function") {
                    CancelMethod();
                } else {
                    bootbox.hideAll();
                }

            }
        }
  });
}


function Confirm(text, urlCallback)
{
    var sessionExist = checkSession();
    if(sessionExist)
    {
        bootbox.confirm({
            title: `<span style="display:inline-flex; align-items:center; gap:6px;"><img src="${logoPath}" alt="logo" style="height:18px;"><span style="margin-top:1px">Attention please!</span></span>`,
		    message: "<div><i class='ti ti-alert-triangle' style='font-size:20px; color:#005ba3'></i> <span style='position: absolute;top: 16px; left: 43px;'>"+text+"</span><div>",
            buttons: {
                cancel: {
                    label: '<i class="icon-off"></i> Cancel',
                    className: 'btn-mini'
                },
                confirm: {
                    label: '<i class="icon-check"></i> Confirm',
                    className: 'btn-mini btn-inverse'
                }
            },
            callback: function (result) {
                if(result) {
                    window.location = urlCallback;	
                }
            }
        });
    }
    else{
        bootbox.alert("Sesi berakhir. Silakan masuk kembali.", function(){ 
            window.location = site_url;
        });
    }
}


function localDateFormat(entryDate, separator) {
    var b = entryDate.split(/\D/);
    return b.reverse().join(separator);
}

function colorDefine(progress_prosen)
{
    var bgColor = "blue-color";
    if(parseInt(progress_prosen) <= 30)
    {
        bgColor = "red-color";
    }
    else if(parseInt(progress_prosen) > 30 && parseInt(progress_prosen) <= 60)
    {
        bgColor = "yellow-color";
    }
    else if(parseInt(progress_prosen) > 60 && parseInt(progress_prosen) <= 75)
    {
        bgColor = "green-color";
    }
    else if(parseInt(progress_prosen) > 75 && parseInt(progress_prosen) <= 90)
    {
        bgColor = "light-blue-color";
    }

    return bgColor;
}


// Jquery Dependency

$("input[data-type='currency']").on({
    keyup: function() {
      formatCurrency($(this));
    },
    blur: function() { 
      formatCurrency($(this), "blur");
    }
});

function finalformatNumber(n, locale) {
    // format number 1000000 to 1,234,567
    if(locale =="id-ID")
    {
        return n.replace(",", "-").replace(".",",").replace("-",".");
    }
    else{
        return n.replace(".", "-").replace(",",".").replace("-",",");
    }
    //return n.replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ",")
}

function formatNumber(n) {
  // format number 1000000 to 1,234,567
  return n.replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ",")
}

/* Currency handle input */
function formatCurrency(input, blur) {
  // appends $ to value, validates decimal side
  // and puts cursor back in right position.
  
  
  // get input value
  var input_val = input.val();

  var locale = input.attr("data-locale");
  
  // don't validate empty input
  if (input_val === "") { return; }
  
  // original length
  var original_len = input_val.length;

  // initial caret position 
  var caret_pos = input.prop("selectionStart");
    
  // check for decimal
  if (input_val.indexOf(".") >= 0) {

    // get position of first decimal
    // this prevents multiple decimals from
    // being entered
    var decimal_pos = input_val.indexOf(".");

    // split number by decimal point
    var left_side = input_val.substring(0, decimal_pos);
    var right_side = input_val.substring(decimal_pos);

    // add commas to left side of number
    left_side = formatNumber(left_side);

    // validate right side
    right_side = formatNumber(right_side);
    
    // On blur make sure 2 numbers after decimal
    if (blur === "blur") {
      right_side += "00";
    }
    
    // Limit decimal to only 2 digits
    right_side = right_side.substring(0, 2);

    // join number by .
    //input_val = "$" + left_side + "." + right_side;
    input_val =left_side + "." + right_side;
    
  } else {
    // no decimal entered
    // add commas to number
    // remove all non-digits
    input_val = formatNumber(input_val);
    //input_val = "$" + input_val;
    
    // final formatting
    if (blur === "blur") {
      input_val += ".00";
      //input_val = finalformatNumber(input_val, locale);
      //input_val;
    }
  }
  
  // send updated string to input
  input.val(input_val);

  // put caret back in the right position
  var updated_len = input_val.length;
  caret_pos = updated_len - original_len + caret_pos;
  input[0].setSelectionRange(caret_pos, caret_pos);
}
/* end currency handle */

function activeFullScreen() {
    if (document.fullscreen) {
        document.exitFullscreen();
    } else {
        document.documentElement.requestFullscreen();
    }
}

document.addEventListener("click", function (e) {
    
    const btn = e.target.closest(".btn-delete");
    if (!btn) return;

    e.preventDefault();
    //e.stopImmediatePropagation(); // 🔥 ini yang nyelamatin

    const url = btn.dataset.url;
    console.log("Delete diklik");
    ConfirmCallback("Apakah anda yakin?", function () {
        fetch(url, {
            method: "POST",
            headers: {
                "Accept": "application/json",
                "X-Requested-With": "XMLHttpRequest",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(res => res.json())
        .then(res => {
            if (res.type === "success") {
                showNotif("success", "Hapus berhasil!"); 
                $('.data-table').DataTable().ajax.reload(null, false);
            } else {
                showNotif("error", "Gagal: "+ res.notif);
            }
        });
    }, false);
});

document.addEventListener("click", function (e) {
    if (e.target.classList.contains("btn-delete-manual")) {
        e.preventDefault();
        const url = e.target.dataset.url;
        Confirm("Apakah anda yakin?", url);
    }
});

document.addEventListener("click", function (e) {
    if (e.target.classList.contains("btn-popup")) {
        e.preventDefault();

        const url = e.target.dataset.url;
        popUp(url);
    }
});

$(document).on("click", ".btn-edit", function(e){
    e.preventDefault();
    popUp($(this).data("url") || this.href);
});

$(document).on("click", ".btn-view", function(e){
    e.preventDefault();
    popUp($(this).data("url") || this.href);
});

function actionMenu(string)
{
    var action_menu = "<div class='float-end'>"+                                   
        "<div class='dropdown d-inline-block'>"+ 
        "<a class='dropdown-toggle' id='dLabel1' data-bs-toggle='dropdown' href='#' role='button' aria-haspopup='false' aria-expanded='false'>"+
        "<i class='las la-ellipsis-v font-24 text-muted'></i>"+ 
        "</a>"+
        "<div class='dropdown-menu dropdown-menu-end' aria-labelledby='dLabel1'>"+ 
            string
        "</div>"+
        "</div>"+
        "</div>";

    return action_menu;
}

window.addEventListener("message", function(event) {
    if (isModalMessage(event) && event.data === "SESSION_EXPIRED") {

        if (window.$ && $('#modal-iframe').length > 0) {
            $('#modal-iframe').iziModal('close');
        }

        bootbox.alert(
            "Sesi berakhir. Silakan masuk kembali.",
            function () {
                window.location = site_url;
            }
        );

    }
});


if ($('.file-crop').length > 0) {
    $('.file-crope').on('click', function () {
        const input = this;
        console.log('ada');

        if (input.files.length > 1) {
            const lastFile = input.files[input.files.length - 1];

            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(lastFile);

            input.files = dataTransfer.files;
        }

    });
}

if ($('.allowed-file').length > 0) {

    $.validator.addMethod("allowedFile", function(value, element) {

        if (!element.files || element.files.length === 0) {
            return true;
        }

        const allowed = allowedFileExtensions;

        const ext = element.files[0].name
            .split('.')
            .pop()
            .toLowerCase();

        if (!allowed.includes(ext)) {
            element.value = '';
            return false;
        }

        return true;

    }, "<i class='fas fa-exclamation-triangle'></i> Format file tidak diperbolehkan.");

    $.validator.addClassRules("allowed-file", {
        allowedFile: true
    });

    $(document).on('click', '.allowed-file', function () {

        const input = this;

        if (!input.files || input.files.length === 0) {
            return;
        }

        const ext = input.files[0].name
            .split('.')
            .pop()
            .toLowerCase();

        if (!allowedFileExtensions.includes(ext)) {

            // Buang file yang tidak valid
            $(input).val('');

            // Trigger ulang validasi
            $(input).valid();
        }
    });

    $('.allowed-file').on('change', function () {
        const input = this;

        if (input.files.length > 1) {
            const lastFile = input.files[input.files.length - 1];

            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(lastFile);

            input.files = dataTransfer.files;
        }

        console.log('FILES LENGTH:', input.files.length);
        console.log('FILES:', [...input.files].map(file => file.name));
    });
}

function checkInboxTask() {
    if(userType != "public" ) {
        $.ajax({
            url: checkInboxUrl,
            type: "GET",
            cache: false,
            success: function (response) {

                const badge = $('#inbox-task-badge');
                const bell_text = $('#top-bell-text');                        
                const bell = $(".top-notification-bell");
                const count = parseInt(response.count) || 0;

                if (count > 0) {
                    badge.text(count).show();                            
                    bell_text.text(count+ ' item(s)');
                    bell.show();
                    $('#menu-notification-bell').removeClass('badge-empty');
                
                } else {
                    badge.hide();                            
                    bell.hide();
                    
                    $('#menu-notification-bell').addClass('badge-empty');
                }

                if (count > 0) {
                } else {
                }
            },
            error: function (xhr) {
                console.error('Gagal mengambil jumlah Inbox Task');
            }
        });
    }
    else{
        return false;
    }
}

// Check pertama kali saat halaman dibuka
checkInboxTask();

// Check otomatis setiap 30 detik
setInterval(checkInboxTask, 30000);


/*
$(document).on('change', '.allowed-file', function () {

    const input = this;

    if (!input.files || input.files.length === 0) {
        return;
    }

    if (input.files.length > 1) {
        const lastFile = input.files[input.files.length - 1];

        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(lastFile);

        input.files = dataTransfer.files;
    }

    console.log('FILES LENGTH:', input.files.length);
    console.log(
        'FILES:',
        [...input.files].map(file => file.name)
    );
});
*/

