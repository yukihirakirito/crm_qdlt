<form action="{{ route('2fa.authenticator') }}" method="post" id="form_reg">
    @csrf
    <input type="hidden" name="secret_key" id="secret_key" value="{{ $data_2fa['google2fa_secret'] }}">
    <input type="hidden" name="route" id="route" value="admin.edu.so_diem">
    <div class="row">
        <div class="col-8">
            <div class="form-group text-center">
                <span>Bạn cần thiết lập 2FA-Google Authenticator để sử dụng chức năng này</span><br>
                <span>Cài đặt Google Authenticator và quét QR-CODE bên dưới để xác nhận đăng ký</span><br>
                {!! $qrImage !!}<br>
                <span>{{ $data_2fa['email'] }}</span><br>
                <span>Mã bí mật: {{ $data_2fa['google2fa_secret'] }}</span><br>
                <em class="kt-font-danger">Hãy lưu lại mã bí mật hoặc hình ảnh của QR-CODE để có thể khôi phục Google Authenticator khi bị mất</em>
            </div>
        </div>
        <div class="col-4">
            <div class="form-group">
                <label for="">Nhập mã xác thực</label>
                <input type="text" name="one_time_password" id="one_time_password" class="form-control">
                <span class="form-text text-muted kt-font-danger" id="show-error"></span>
            </div>
            <div class="form-group">
                <button class="btn btn-success">Xác nhận</button>
            </div>
        </div>
    </div>
</form>
