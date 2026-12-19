<?php
//$path = public_path('assets/images/bg_login.jpg');
return [
    'logo'=>'data:image/png;base64,'.base64_encode(file_get_contents(public_path('assets/images/logo.png'))),
    'logo-login'=>'data:image/png;base64,'.base64_encode(file_get_contents(public_path('assets/images/logo-login.png'))),
    'logo-sm'=>'data:image/png;base64,'.base64_encode(file_get_contents(public_path('assets/images/logo-sm.png'))),
    'logo-sm2'=>'data:image/png;base64,'.base64_encode(file_get_contents(public_path('assets/images/logo-sm2.png'))),
    'logo-white'=>'data:image/png;base64,'.base64_encode(file_get_contents(public_path('assets/images/logo-white.png'))),
    'bg-login'=>'data:image/png;base64,'.base64_encode(file_get_contents(public_path('assets/images/bg-login.jpg')))
];