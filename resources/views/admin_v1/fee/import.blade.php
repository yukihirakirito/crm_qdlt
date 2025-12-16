@extends('layouts.admin_v1.main')
@section('title', 'Import hoá đơn')
@section('breadcrumb')
<span class="kt-subheader__breadcrumbs-separator"></span>
<span class="text-secondary">Quản lý phí</a>
@endsection
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__body">
                <h5 style="color: red">
                    <b>
                        Lưu ý: <br>
                        <ul>
                            <li>
                                Đây là chức năng tạo số dư cho tài khoản sv trường hợp sv nộp tiền theo hình thức cũ(
                                Chuyển khoản).
                            </li>
                            <li>
                                Các giao dịch là thanh toán Học lại | Thi lại | Khác được ghi nhận thành công trên DNG không
                                import vào đây ( trừ khoản thu là Học phí)
                            </li>
                        </ul>
                    </b>
                </h5>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-6">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__body">
                @if (session('status'))
                    <div class="alert alert-{{ session('status')['type'] }} alert-bold" role="alert">
                        <div class="alert-text">{{ session('status')['messages'] }}</div>
                    </div>
                @endif
                <form action="{{ route('admin.fee.import.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="">File import</label><span class="kt-font-danger">*</span>
                        <input type="file" class="form-control" name="file" accept=".xlsx" required>
                        <small>Chỉ được tải lên .xlsx(Excel).</small>&nbsp;<a
                            href="{{ asset('/example/import/import_fee_example.xlsx') }}"
                            class="kt-link kt-font-danger"><small>Nhấn vào đây để tải xuống file mẫu</small></a><br>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-success btn-block">Import hoá đơn thanh toán</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__body">
                {{-- <div class="form-group">
                    <label for="term_type">Kỳ học</label>
                    <select name="term_type" data-type="term_type" id="term_type" class="form-control">
                        <option value="1">Kỳ Tiếp theo</option>
                        <option value="2">Kỳ hiện tại</option> --}}
                        {{-- @foreach($terms ?? [] as $k => $term)
                            <option value="{{$term->id}}" {{ $k == 0 ? 'selected' : ''}}>{{$term->term_name}}</option>
                        @endforeach --}}
                    {{-- </select>
                    <small><b>Lưu ý: </b> Hệ thống sẽ tự động chọn kỳ mới nhất để trừ phí</small>
                </div> --}}
                <div class="form-group">
                    <button style="margin-bottom: 5px" type="button" class="btn btn-primary btn-sm btn-scan-fee">Quét phí </button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@section('js')
<script>
    $('.btn-scan-fee').click((e) => {
            e.preventDefault();
            $.ajax({
                dataType: 'json',
                type: 'POST',
                url: '{{ route('api.v1.fee.scan_fee') }}',
                data: {
                    '_token': '{{ csrf_token() }}',
                    'term_type': $('#term_type').val(),
                },
                beforeSend: function(){
                    $('.btn-scan-fee').addClass('disabled')
                    .text('Đang tiến hành quét phí.... ');
                    // .prop('disabled', false);
                },
                success: function ( data ) {
                    $('.btn-scan-fee').removeClass('disabled')
                    .text('Quét phí');

                    KTApp.unblock('.loading-data');
                    alert(data.message);
                },
                error: function ( data ) {
                    $('.btn-scan-fee').removeClass('disabled')
                    .text('Quét phí');

                    KTApp.unblock('.loading-data');
                    alert(data.responseJSON.message);
                    console.log(2, data);
                }
            });
        });
</script>
@endsection
