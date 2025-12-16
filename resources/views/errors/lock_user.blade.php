<!DOCTYPE html>
<html lang="en" >
<!-- begin::Head -->
<head><!--begin::Base Path (base relative path for assets of this page) -->
    <meta charset="utf-8"/>

    <title>Chức năng tạm thời bị khóa</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!--begin::Page Custom Styles(used by this page) -->
    <link href="{{ asset('/theme/admin_v1/css/demo1/pages/error/error-5.css') }}" rel="stylesheet" type="text/css" />
    <!--end::Page Custom Styles -->

    <!--begin::Global Theme Styles(used by all pages) -->
    <link href="{{ asset('/theme/admin_v1/vendors/global/vendors.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/theme/admin_v1/css/demo1/style.bundle.css') }}" rel="stylesheet" type="text/css" />
    <!--end::Global Theme Styles -->

    <!--begin::Layout Skins(used by all pages) -->

    <link href="{{ asset('/theme/admin_v1/css/demo1/skins/header/base/light.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/theme/admin_v1/css/demo1/skins/header/menu/light.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/theme/admin_v1/css/demo1/skins/brand/dark.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/theme/admin_v1/css/demo1/skins/aside/dark.css') }}" rel="stylesheet" type="text/css" />        <!--end::Layout Skins -->
    <link href="{{ asset('/css/web.css') }}" rel="stylesheet" type="text/css" />        <!--end::Layout Skins -->

    
</head>
<!-- end::Head -->

<!-- begin::Body -->
<body  class="kt-quick-panel--right kt-demo-panel--right kt-offcanvas-panel--right kt-header--fixed kt-header-mobile--fixed kt-subheader--enabled kt-subheader--fixed kt-subheader--solid kt-aside--enabled kt-aside--fixed kt-page--loading"  >


<!-- begin:: Page -->
<div class="kt-grid kt-grid--ver kt-grid--root">
    <div class="kt-grid__item kt-grid__item--fluid kt-grid  kt-error-v5" style="background-image: url({{ asset('/theme/admin_v1/media//error/bg5.jpg') }});">
        <div class="kt-error_container">
		<span class="kt-error_title">
			<h1>404</h1>
		</span>
            <p class="kt-error_subtitle">
                Chức năng tạm thời bị khóa
            </p>
            <p class="kt-error_description">
                Vui lòng truy cập lại sau
                <a href="mailto:{{ env('EMAIL_ADMIN') }}">{{ env('EMAIL_ADMIN') }}</a>
            </p>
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


</body>
<!-- end::Body -->
</html>
