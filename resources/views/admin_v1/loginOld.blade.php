<!DOCTYPE html>
<html lang="en" >
<!-- begin::Head -->
<head>
    <meta charset="utf-8"/>

    <title>{{ config('app.name') }}</title>
    <meta name="description" content="Login page example">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!--begin::Page Custom Styles(used by this page) -->
    <link href="{{ asset('/theme/admin_v1/css/demo1/pages/login/login-3.css') }}" rel="stylesheet" type="text/css" />
    <!--end::Page Custom Styles -->

    <!--begin::Global Theme Styles(used by all pages) -->
    <link href="{{ asset('/theme/admin_v1/vendors/global/vendors.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/theme/admin_v1/css/demo1/style.bundle.css') }}" rel="stylesheet" type="text/css" />
    <!--end::Global Theme Styles -->
    <link href="{{ asset('css/web.css') }}" rel="stylesheet">
    <link rel="shortcut icon" href="/images/favicon.ico" />
    <style>

        body{
            box-sizing: border-box;
            margin: 0px;
            padding: 0px;
            font-family: Arial,sans-serif;
    
        }
        #kt_login{
            position: relative;
        	display: flex;
            justify-content: center;
	        align-items: center;

        }
        .background{
            position:absolute;
            width: 100%;
            height: 100%;
            background-size: 100% 100%; 
            z-index: 1;
            background-image: linear-gradient(
                rgba(0, 0, 0, 0.5), 
                rgba(0, 0, 0, 0.5)
            ),url({{ asset('/images/background-01.jpg')}});
        }
        .kt-login__container{
            position:absolute;
            z-index: 2;
            background-color: white;
            border-radius: 10px;
            padding: 24px 16px;
            max-width: 450px;
            min-width: 400px;
            width: 40%;
            padding: 16px 24px;
        } 
        .kt-login__container form{
            position: relative;
            min-width: 300px;
            width: 364px;
            max-width: 400px;
            padding: 12px 16px;
            margin: auto;
        }
        .kt-login__container .kt-form .kt-login__logo{
            text-align: center;
            color: #333;
            margin-bottom: 50px;
        }
        .kt-login__container .kt-form .grid .kt-login__options{
            position: relative;
            width: 100%;
            height: 46px;
            margin: 10px 0px;
            -webkit-transition: height .40s ease;
            -moz-transition: height .40s ease;
            -ms-transition: height .40s ease;
            -o-transition: height .40s ease;
            transition: height .40s ease;
        }
        .kt-login__container .kt-form .grid .kt-login__options #btn_login_google{
            width: 100%;
            height: 46px;
            background-color: white;
            padding: 12px 16px;
            font-size: 16px;
            border: 1px solid rgb(161, 158, 158);
            /* border: 1px solid rgb(31, 31, 31); */
            outline: none;
            border-radius: 4px;
        }

        .kt-login__container .kt-form .grid .kt-login__options .google_icon{
            position: absolute; 
            fill: rgb(54, 59, 66); 
            height: 18px; width: 18px; 
            left: 24px; 
            top: 15px;
        }
        .slad{
            position: absolute;
            width: 35%;
            display: inline-block;
            margin: 22px 0px;
            flex: 1 1 0%;
        }
        #hr-left{
            left: 0px;
        }
        #hr-right{
            right: 0px;
        }
        .middle-slad{
            position: absolute;
            display: inline-block;
            width: 20%;
            /* margin: 24px 0px; */
            background-color: rgb(255, 255, 255);
            color: rgb(97, 97, 97);
            font-size: 12px;
            line-height: 46px;
            left: 50%;
            transform: translateX(-50%);
            text-align: center;
        }
        .kt-login__container .kt-form .grid .kt-login__options #btn_login_google{
            font-weight: 600;
            background-color: rgb(235, 243, 255);
            color: rgb(0, 65, 158);
            border: 1px solid rgb(10, 73, 161);
        }
        .kt-login__container .kt-form .grid .kt-login__options #btn_login_google:hover{
            box-shadow: 0px 0px 5px rgba(55, 64, 202, 0.5);
            border: 1px solid rgb(63, 75, 248, 0.5);
            color: rgb(5, 18, 207);
            border: 1px solid rgb(10, 73, 161);
        }
        .kt-login__container .kt-form .grid .btn_login{
            margin-bottom: 30px;
        }

    </style>
</head>
<!-- end::Head -->

<!-- begin::Body -->
<body  class="kt-quick-panel--right kt-demo-panel--right kt-offcanvas-panel--right kt-header--fixed kt-header-mobile--fixed kt-subheader--enabled kt-subheader--fixed kt-subheader--solid kt-aside--enabled kt-aside--fixed kt-page--loading"  >
<!-- begin:: Page -->
<div class="kt-grid kt-grid--ver kt-grid--root" >
    <div class="kt-grid kt-grid--hor kt-grid--root  kt-login kt-login--v3 kt-login--signin background_img" id="kt_login">
        <div class="background" id="background_img">

        </div>
        <div class="kt-login__container">
            <form class="kt-form" action="{{ route('login') }}" method="post">
                <div class="kt-login__logo" >
                </div>
                @csrf
                @if(session('status'))
                <div class="alert alert-danger alert-dismissible" role="alert">
                    <div class="alert-text">Thông tin đăng nhập không chính xác!</div>
                    <div class="alert-close">
                        <i class="flaticon2-cross kt-icon-sm" data-dismiss="alert"></i>
                    </div>
                </div>
                @endif
                <div class="grid">
                    <div class="kt-login__options" id="slad_space">
                        <hr class="slad" id="hr-left">
                        <p class="middle-slad">Đăng nhập</p>
                        <hr class="slad" id="hr-right">
                    </div>
                    <div class="kt-login__options btn_login">
                        <button type="button" id="btn_login_google" class="">
                            {{-- <i class="fab fa-google"></i> --}}
                            <svg aria-hidden="true" class="google_icon" viewBox="0 0 24 24" role="img" aria-labelledby="Google26ba05a0-5940-4580-a85b-c0e3ba017c08 Google26ba05a0-5940-4580-a85b-c0e3ba017c08Desc" xmlns="http://www.w3.org/2000/svg">
                                <title id="Google26ba05a0-5940-4580-a85b-c0e3ba017c08">Google</title><g fill="none" fill-rule="evenodd" role="presentation">
                                <path d="M23.52 12.273c0-.851-.076-1.67-.218-2.455H12v4.642h6.458a5.52 5.52 0 01-2.394 3.622v3.01h3.878c2.269-2.088 3.578-5.165 3.578-8.82z" fill="#4285F4" fill-rule="nonzero"></path>
                                <path d="M12 24c3.24 0 5.956-1.075 7.942-2.907l-3.878-3.011c-1.075.72-2.45 1.145-4.064 1.145-3.125 0-5.77-2.11-6.715-4.947H1.276v3.11A11.995 11.995 0 0012 24z" fill="#34A853" fill-rule="nonzero"></path>
                                <path d="M5.285 14.28A7.213 7.213 0 014.91 12c0-.79.136-1.56.376-2.28V6.61H1.276A11.995 11.995 0 000 12c0 1.936.464 3.77 1.276 5.39l4.01-3.11z" fill="#FBBC05" fill-rule="nonzero"></path>
                                <path d="M12 4.773c1.762 0 3.344.605 4.587 1.794l3.442-3.442C17.951 1.19 15.235 0 12 0 7.31 0 3.25 2.69 1.276 6.61l4.01 3.11C6.228 6.884 8.874 4.773 12 4.773z" fill="#EA4335" fill-rule="nonzero"></path>
                                <path d="M0 0h24v24H0z"></path></g>
                            </svg>
                            Google
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- end:: Page -->


<!-- begin::Global Config(global config for global JS sciprts) -->
<script>
    var KTAppOptions = {"colors":{"state":{"brand":"#5d78ff","dark":"#282a3c","light":"#ffffff","primary":"#5867dd","success":"#34bfa3","info":"#36a3f7","warning":"#ffb822","danger":"#fd3995"},"base":{"label":["#c5cbe3","#a1a8c3","#3d4465","#3e4466"],"shape":["#f0f3ff","#d9dffa","#afb4d4","#646c9a"]}}};
</script>
<!-- end::Global Config -->

<!--begin::Global Theme Bundle(used by all pages) -->
<script src="{{ asset('/theme/admin_v1/vendors/global/vendors.bundle.js') }}" type="text/javascript"></script>
<script src="{{ asset('/theme/admin_v1/js/demo1/scripts.bundle.js') }}" type="text/javascript"></script>
<!--end::Global Theme Bundle -->

<!--begin::Page Scripts(used by this page) -->
<script src="{{ asset('/theme/admin_v1/js/demo1/pages/login/login-general.js') }}" type="text/javascript"></script>
<!--end::Page Scripts -->
<script>
    $( document ).ready(function() {
        document.querySelector("#btn_login_google").addEventListener("click", login);
        function login() {
            location.href = '/login/google';
        };
    });
    
</script>
</body>
<!-- end::Body -->
</html>