<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="{{ asset('assets') }}/images/favicon.png">  

    <title>SIREKAPTL - Sistem Informasi Rekapitulasi Tindak Lanjut Laporan Hasil Pemeriksaan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">

    <style type="text/css">
            .error-template {padding: 40px 15px;text-align: center;}
            .error-actions {margin-top:15px;margin-bottom:15px;}
            .error-actions .btn { margin-right:10px; }
    </style>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="error-template">
                    
                    <h1>
                        Mohon Maaf</h1>
                    <div class="error-details">
                        Halaman tidak ditemukan (error 404)
                    </div>
                    <div class="error-actions">
                        

                        <br/>
                        <p><br/>
                        <a href="{{url('/')}}" style="text-decoration: none">Home</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>