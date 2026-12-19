<!DOCTYPE html>
<html lang="en">
    <head>

        <meta charset="utf-8" />
        <title>{{ config('app.name') }}</title>
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta content="MONEV - Monitoring &amp; Evaluation App" name="description" />
        <meta content="" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />

        <!-- App favicon -->
        <link rel="shortcut icon" href="{{ asset('assets') }}/images/favicon.png">    

        <!-- App css -->
        <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/plugins/datatables/media/css/jquery.dataTables.css">
        <link href="{{ asset('assets') }}/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets') }}/css/icons.min.css" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets') }}/css/app.min.css" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets') }}/css/custom.css" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" href="{{ asset('assets') }}/css/iziModal.css" />
        <script src="{{ asset('assets') }}/js/jquery-3.5.1.js"></script>
        <script src="{{ asset('assets') }}/js/jquery-ui.js"></script>         
        <script src="{{ asset('assets') }}/plugins/bootbox/bootbox.js"></script>
        <script src="{{ asset('assets') }}/plugins/bootbox/bootbox.locales.min.js"></script>
        <script src="{{ asset('assets') }}/js/iziModal.min.js"></script>
        <script src="{{ asset('assets') }}/js/jquery.idle.js"></script>
        <script src="{{ asset('assets') }}/js/moment.js"></script>
         <script>
            var assets = "{{ asset('assets') }}";
            var site_url = "{{url('/')}}";

            function popUp(url, widthSize, height){
                $('#modal-iframe').iziModal('destroy');
                $("#modal-iframe").iziModal({
                    iframe: true,
                    width: widthSize,
                    iframeHeight: height,
                    iframeURL: url,
                    fullscreen: true,
                    closeButton: true,
                    radius: 0,
                    headerColor: '#00A8DB',
                    background 	:'#fff',
                    padding: '0px',
                    focusInput: true,
                    arrowKeys : true,
                    navigateCaption: true,
                    transitionIn: 'fadeInDown',
                    transitionOut: 'fadeOutDown',
                    title: "<img src='"+assets+"/images/small-logo.png'>",
                });
                $('#modal-iframe').iziModal('open');
            }
         </script>
         <style>
            .page-wrapper img{
                width: 100% !important;
                height: auto !important;
            }
         </style>
    </head>

    <body id="body" class="">    
        <input type='hidden' id='username' value="{{session('user')}}"/>
        {{ csrf_field() }}    
        <div id="modal-iframe">
            <!-- data-iziModal-fullscreen="true"  data-iziModal-title="Welcome"  data-iziModal-subtitle="Subtitle"  data-iziModal-icon="icon-home" -->
            <!-- Modal content -->
        </div>
        @if(Session::has('notif')) 
            @if(Session::get('notif')['type'] == "error")
                @if(!empty(Session::get('notif')['exception']))
                    <div class="alert alert-danger border-0" role="alert">                    
                        <strong>Error: </strong> {{Session::get('notif')['exception']}}                    
                    </div>
                @endif
            @endif
        @endif
        

        <div class="container-fluid">  
          @yield('content')            
        </div>
        <div id="notification-popup" class="toast position-fixed" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <h6 class="me-auto my-0"><img src="{{ asset('assets') }}/images/logo-sm2.png" alt="" height="13" ></h6>
                <small id="notification-type" class="">Notification</small>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body" id="notify-body"></div>
        </div>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">{{ csrf_field() }}</form>
        <!-- end page-wrapper -->

        <!-- Javascript  -->   

        <!-- App js -->
        
        <script src="{{ asset('assets') }}/js/app.js"></script>
        <script>
        @if(Session::has('notif')) 
            showNotif("{{ Session::get('notif')['type'] }}", "{{ Session::get('notif')['notification'] }}");

            if(window.parent.$('.data-table').length > 0 ) {
                window.parent.$('.data-table').DataTable().ajax.reload();
            }  

            if(window.parent.$('#modal-iframe').length > 0) {
                @if(Session::get('notif')['type'] == "success")
                    setTimeout(function(){
                        window.parent.$('#modal-iframe').iziModal('close'); 
                    }, 1500);

                    setTimeout(function(){
                        if (typeof window.parent.closeMe == 'function') { 
                            exist = window.parent.closeMe(); 
                        }

                    }, 2000);

 
                @endif
            }
        @endif 

        $(document).idle({
            onIdle: function()
            {        
                var sessionExist = checkSession();
                if(sessionExist === false) {
                    if(window.parent.$('#modal-iframe').length > 0) {
                        window.parent.$('#modal-iframe').iziModal('close');
                    }

                    setTimeout(function(){
                        bootbox.alert("Session telah expired, anda harus login kembali!", function(){ 
                            window.location = site_url;
                        });
                    }, 800);            
                }      
            },
            idle: 90000
        })

        $('form').on('reset', function() {
            $("input[type='hidden']", $(this)).val('');
        });
        </script>
    @include('template.auditAction')
    </body>
    <!--end body-->
</html>

