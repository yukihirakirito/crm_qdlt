<!DOCTYPE html>
<html lang="en">
<!-- begin::Head -->
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Lỗi 401 - Access denied {{ config('app.name') }}</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Page Custom Styles -->
    <link href="{{ asset('/theme/admin_v1/css/demo1/pages/error/error-5.css') }}" rel="stylesheet" type="text/css" />
    <link rel="shortcut icon" href="{{ config('app.favicon_path') }}"> 
    <link rel="apple-touch-icon" href="{{ asset('/images/apple-icon.png') }}">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('/css/bootstrap.min.css') }}" type="text/css">

    <!-- Font Awesome for icon thay thế -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
</head>
<!-- end::Head -->
<body class="error-page">
	
    <!-- Main Wrapper -->
    <div class="main-wrapper">
      <div class="error-box">
        <img src="{{ asset('/images/error/img-01.svg') }}" alt="img" class="img-fluid bg-01">
        <img src="{{ asset('/images/error/img-02.svg') }}" alt="img" class="img-fluid bg-02">
        <img src="{{ asset('/images/error/img-03.svg') }}" alt="img" class="img-fluid bg-03">
        <img src="{{ asset('/images/error/img-04.svg') }}" alt="img" class="img-fluid bg-04">
        <img src="{{ asset('/images/error/img-05.svg') }}" alt="img" class="img-fluid bg-05">
        <img src="{{ asset('/images/error/img-06.svg') }}" alt="img" class="img-fluid bg-06">
        <div class="error-logo">
          <a href="{{ url('/') }}">
               <img src="{{ asset(config('app.logo_path')) }}" class="img-fluid" alt="Logo">
          </a> 
        </div>
        <div class="error-box-img">
          <img src="{{ asset('/images/error/error-03.svg') }}" alt="img" class="img-fluid">
        </div>
        <h3 class="h2 mb-3">Oops! Bạn không có quyền truy cập</h3>
        <span><b class="font-weight-bold" style="text-decoration: underline;">Mã quyền</b>: <i>{{ Request::get('permission') }}</i></span>
        <p class="font-weight-normal">Nếu bạn thấy lỗi này, vui lòng liên hệ quản trị viên.</p>
        <!-- Phần hiển thị email với CSS mới -->
        <a href="mailto:{{ env('EMAIL_ADMIN') }}" class="email-display">
            <i class="fas fa-envelope me-1"></i> {{ env('EMAIL_ADMIN') }}
        </a>
        <br><br>
        <!-- Thay đổi icon quay lại trang chủ -->
        <a href="{{ route('admin.home') }}" class="btn back-to-home-btn d-inline-flex align-items-center">
            <i class="fas fa-chevron-left me-1"></i> Quay lại trang chủ
        </a>
      </div>
    </div>
    <!-- /Main Wrapper -->

    <!-- jQuery -->
    <script src="{{ asset('/js/jquery-3.7.1.min.js') }}" type="text/javascript"></script>
		
    <!-- Bootstrap Core JS -->
    <script src="{{ asset('/js/bootstrap.bundle.min.js') }}" type="text/javascript"></script>
    
    <!-- Custom JS -->
    <script src="{{ asset('/js/script.js') }}" type="text/javascript"></script>
</body>
<!-- end::Body -->
</html>
