<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    <link href="{{ asset('/bootstrap-4.1.3/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('/css/colors/blue_home.css') }}" id="theme" rel="stylesheet">
    <link href="{{ asset('css/web.css') }}" rel="stylesheet">

</head>

<body class="fix-header card-no-border">
<div id="main-wrapper">
    @include('layouts.home.header')
    <div class="container-fluid" style="padding: 0">
    </div>
    <div class="container">
        @yield('content')
        @include('layouts.home.footer')
    </div>

</div>

<script src="{{ asset('/assets/plugins/jquery/jquery.min.js') }}"></script>
<!-- Bootstrap tether Core JavaScript -->
<script src="{{ asset('/assets/plugins/bootstrap/js/tether.min.js') }}"></script>
<script src="{{ asset('/bootstrap-4.1.3/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('/js/jquery.validate.min.js') }}"></script>
<script src="{{ asset('/js/jquery.blockUI.js') }}"></script>
<script src="{{ asset('/js/home.js') }}"></script>
@yield('js')

</body>
</html>