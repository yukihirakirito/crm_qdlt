@extends('layouts.home.main')
@section('content')
    <!-- Modal -->
    <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="">
                <div class="modal-body">
                    <form id="login_form" action="{{ route('login') }}">
                        <div class="form-group text-center">
                            <img src="{{  asset(config('app.logo_path')) }}" alt="" width="150">
                        </div>
                        <div class="form-group">
                            <label for="username">Tài khoản</label>
                            <input type="text" class="form-control" id="username" name="username" placeholder="Nhập tài khoản" autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label for="password">Mật khẩu</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Nhập mật khẩu" autocomplete="off">
                        </div>
                        <span class="red msg"></span>
                        <div>
                            <button type="button" id="btn_login" class="btn btn-primary btn-block">Đăng nhập</button>
                            <hr>
                            <button type="button" id="btn_login_google" class="btn btn-primary btn-block border-top">Đăng nhập với tài khoản Google</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>

    </script>
@endsection