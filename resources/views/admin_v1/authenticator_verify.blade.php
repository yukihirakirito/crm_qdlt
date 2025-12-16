@if(session('status'))
    <div class="alert alert-solid-{{ session('status')['type'] }} alert-bold" role="alert">
        <div class="alert-text">{{ session('status')['messages'] }}</div>
    </div>
@endif
<form action="{{ route('2fa.authenticator') }}" method="post">
    @csrf
    <input type="hidden" name="route" id="route" value="{{ $route_view }}">
    <div class="row">
        <div class="offset-4 col-4">
            <div class="form-group">
                <label for="">Nhập mã xác thực Google Authenticator</label>
                <input type="text" name="one_time_password" id="one_time_password" class="form-control" autocomplete="off" required>
                <span class="form-text text-muted kt-font-danger" id="show-error"></span>
            </div>
            <div class="form-group">
                <button type="submit" value="verify" name="authenticator" class="btn btn-success">Xác nhận</button>
            </div>
        </div>
    </div>
</form>
