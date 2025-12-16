@extends('layouts.admin_v1.main')

@section('title', 'Thanh toán công nợ')

@section('content')
<div class="kt-container  kt-container--fluid  kt-grid__item kt-grid__item--fluid">
    <div class="row">
        <div class="col-lg-12">
            <!--begin::Portlet-->
            <div class="kt-portlet kt-portlet--height-fluid">
                <div class="kt-portlet__head kt-portlet__head--lg">
                    <div class="kt-portlet__head-label">
                        <span class="kt-portlet__head-icon">
                            <i class="flaticon2-plus kt-font-success"></i>
                        </span>
                        <h3 class="kt-portlet__head-title">
                            Thanh toán công nợ
                            <span class="kt-portlet__head-desc">
                                Xử lý thanh toán cho sinh viên {{ $debt->user_code }}
                            </span>
                        </h3>
                    </div>
                    <div class="kt-portlet__head-toolbar">
                        <div class="kt-portlet__head-wrapper">
                            <div class="kt-portlet__head-actions">
                                <a href="{{ route('admin.debt.list') }}" class="btn btn-clean btn-icon-sm">
                                    <i class="la la-arrow-left"></i>
                                    Quay lại
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <!-- Thông tin công nợ -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="kt-widget kt-widget--user-profile-3">
                                <div class="kt-widget__top">
                                    <div class="kt-widget__content">
                                        <div class="kt-widget__head">
                                            <div class="kt-widget__title">
                                                Thông tin công nợ
                                            </div>
                                        </div>
                                        <div class="kt-widget__subhead">
                                            <div class="kt-widget__desc">
                                                <strong>Mã sinh viên:</strong> {{ $debt->user_code }}<br>
                                                <strong>Tài khoản:</strong> {{ $debt->user_login }}<br>
                                                <strong>Kỳ học:</strong> {{ $debt->term_name }}<br>
                                                <strong>Loại phí:</strong> {{ $debt->type_fee_name }}<br>
                                                <strong>Tổng tiền:</strong> <span class="kt-font-danger">{{ number_format($debt->amount, 0, ',', '.') }} VNĐ</span><br>
                                                <strong>Đã thanh toán:</strong> <span class="kt-font-success">{{ number_format($debt->paid_amount, 0, ',', '.') }} VNĐ</span><br>
                                                <strong>Còn lại:</strong> <span class="kt-font-warning">{{ number_format($debt->remaining_amount, 0, ',', '.') }} VNĐ</span><br>
                                                <strong>Trạng thái:</strong>
                                                <span class="kt-badge {{ $debt->status_badge_class }} kt-badge--inline">
                                                    {{ $debt->status_name }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($wallet && 0)
                        <div class="col-md-6">
                            <div class="kt-widget kt-widget--user-profile-3">
                                <div class="kt-widget__top">
                                    <div class="kt-widget__content">
                                        <div class="kt-widget__head">
                                            <div class="kt-widget__title">
                                                Thông tin ví sinh viên
                                            </div>
                                        </div>
                                        <div class="kt-widget__subhead">
                                            <div class="kt-widget__desc">
                                                <strong>Số dư hiện tại:</strong>
                                                <span class="kt-font-success">{{ number_format($wallet->balance, 0, ',', '.') }} VNĐ</span><br>
                                                <strong>Trạng thái ví:</strong>
                                                @if($wallet->is_locked)
                                                    <span class="kt-badge kt-badge--danger kt-badge--inline">Đã khóa</span>
                                                    @if($wallet->lock_reason)
                                                        <br><small class="text-muted">Lý do: {{ $wallet->lock_reason }}</small>
                                                    @endif
                                                @else
                                                    <span class="kt-badge kt-badge--success kt-badge--inline">Hoạt động</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Form thanh toán -->
                    <div class="kt-separator kt-separator--border-dashed kt-separator--space-lg"></div>

                    <form action="{{ route('admin.debt.payment', $debt->id) }}" method="POST" id="payment-form">
                        @csrf

                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="payment_type">Phương thức thanh toán <span class="kt-font-danger">*</span></label>
                                    <select class="form-control" id="payment_type" name="payment_type" required>
                                        <option value="">-- Chọn phương thức --</option>
                                        @if($wallet && !$wallet->is_locked && $wallet->balance >= $debt->remaining_amount)
                                            <option value="wallet">Thanh toán từ ví sinh viên</option>
                                        @endif
                                        <option value="direct">Thanh toán trực tiếp</option>
                                    </select>
                                </div>

                                <div class="form-group" id="payment_method_group" style="display: none;">
                                    <label for="payment_method">Hình thức thanh toán <span class="kt-font-danger">*</span></label>
                                    <select class="form-control" id="payment_method" name="payment_method">
                                        <option value="">-- Chọn hình thức --</option>
                                        <option value="cash">Tiền mặt</option>
                                        <option value="bank_transfer">Chuyển khoản</option>
                                        <option value="card">Thẻ</option>
                                        <option value="other">Khác</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="amount">Số tiền thanh toán <span class="kt-font-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" class="form-control" id="amount" name="amount"
                                               value="{{ $debt->remaining_amount }}"
                                               min="1" max="{{ $debt->remaining_amount }}"
                                               step="1" required>
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-secondary" id="pay-full-btn">
                                                Thanh toán đủ
                                            </button>
                                        </div>
                                    </div>
                                    <span class="form-text text-muted">
                                        Số tiền còn lại: {{ number_format($debt->remaining_amount, 0, ',', '.') }} VNĐ
                                        <br><span id="payment-hint">
                                            @if($debt->remaining_amount < 1000)
                                                <span class="text-info">Số tiền còn lại nhỏ hơn 1,000 VNĐ - có thể thanh toán đủ {{ number_format($debt->remaining_amount, 0, ',', '.') }} VNĐ</span>
                                            @else
                                                Số tiền tối thiểu: 1,000 VNĐ
                                            @endif
                                        </span>
                                    </span>
                                </div>

                                <div class="form-group">
                                    <label for="invoice_id">Mã hóa đơn/Giao dịch</label>
                                    <input type="text" class="form-control" id="invoice_id" name="invoice_id"
                                           placeholder="Nhập mã hóa đơn hoặc mã giao dịch (nếu có)">
                                </div>

                                <div class="form-group">
                                    <label for="note">Ghi chú</label>
                                    <textarea class="form-control" id="note" name="note" rows="3"
                                              placeholder="Nhập ghi chú về giao dịch (tùy chọn)"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="kt-separator kt-separator--border-dashed kt-separator--space-lg"></div>

                        <div class="kt-form__actions">
                            <button type="submit" class="btn btn-success" id="submit-btn">
                                <i class="la la-check"></i>
                                Xác nhận thanh toán
                            </button>
                            <a href="{{ route('admin.debt.list') }}" class="btn btn-secondary">
                                <i class="la la-arrow-left"></i>
                                Hủy bỏ
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            <!--end::Portlet-->
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
$(document).ready(function() {
    // Xử lý thay đổi phương thức thanh toán
    $('#payment_type').change(function() {
        var paymentType = $(this).val();
        var paymentMethodGroup = $('#payment_method_group');
        var paymentMethod = $('#payment_method');

        if (paymentType === 'wallet') {
            paymentMethodGroup.hide();
            paymentMethod.val('wallet').prop('required', false);
        } else if (paymentType === 'direct') {
            paymentMethodGroup.show();
            paymentMethod.val('').prop('required', true);
        } else {
            paymentMethodGroup.hide();
            paymentMethod.val('').prop('required', false);
        }
    });

    // Xử lý nút thanh toán đủ
    $('#pay-full-btn').click(function() {
        $('#amount').val({{ $debt->remaining_amount }});
        $('#amount').trigger('input');
    });

    // Xử lý submit form
    $('#payment-form').submit(function(e) {
        var paymentType = $('#payment_type').val();
        var amount = parseFloat($('#amount').val());
        var remainingAmount = {{ $debt->remaining_amount }};

        if (!paymentType) {
            alert('Vui lòng chọn phương thức thanh toán');
            e.preventDefault();
            return false;
        }

        // Kiểm tra số tiền hợp lệ
        if (isNaN(amount) || amount < 1) {
            alert('Số tiền thanh toán phải lớn hơn 0 VNĐ');
            e.preventDefault();
            return false;
        }

        // Kiểm tra số tiền tối thiểu (trừ trường hợp thanh toán đủ số tiền còn lại)
        if (amount < 1000 && amount !== remainingAmount) {
            alert('Số tiền thanh toán tối thiểu là 1,000 VNĐ.\n\nNếu muốn thanh toán hết nợ, vui lòng nhập chính xác số tiền còn lại: ' + new Intl.NumberFormat('vi-VN').format(remainingAmount) + ' VNĐ');
            e.preventDefault();
            return false;
        }

        if (amount > remainingAmount) {
            alert('Số tiền thanh toán không được vượt quá số tiền còn lại (' + new Intl.NumberFormat('vi-VN').format(remainingAmount) + ' VNĐ)');
            e.preventDefault();
            return false;
        }

        // Kiểm tra số tiền phải là số nguyên
        if (amount % 1 !== 0) {
            alert('Số tiền phải là số nguyên (không có phần thập phân)');
            e.preventDefault();
            return false;
        }

        if (paymentType === 'direct' && !$('#payment_method').val()) {
            alert('Vui lòng chọn hình thức thanh toán');
            e.preventDefault();
            return false;
        }

        @if($wallet && !$wallet->is_locked)
        // Kiểm tra số dư ví nếu thanh toán bằng ví
        if (paymentType === 'wallet') {
            var walletBalance = {{ $wallet->balance }};
            if (amount > walletBalance) {
                alert('Số dư ví không đủ. Số dư hiện tại: ' + new Intl.NumberFormat('vi-VN').format(walletBalance) + ' VNĐ');
                e.preventDefault();
                return false;
            }
        }
        @endif

        // Xác nhận thanh toán
        var confirmMessage = 'Xác nhận thanh toán ' + new Intl.NumberFormat('vi-VN').format(amount) + ' VNĐ?';
        if (paymentType === 'wallet') {
            confirmMessage += '\n\nThanh toán từ ví sinh viên.';
            @if($wallet)
            confirmMessage += '\nSố dư sau thanh toán: ' + new Intl.NumberFormat('vi-VN').format({{ $wallet->balance }} - amount) + ' VNĐ';
            @endif
        }

        if (!confirm(confirmMessage)) {
            e.preventDefault();
            return false;
        }

        // Disable submit button để tránh double submit
        $('#submit-btn').prop('disabled', true).html('<i class="la la-spinner la-spin"></i> Đang xử lý...');
    });

    // Format số tiền khi nhập
    $('#amount').on('input', function() {
        var value = parseFloat($(this).val());
        var remainingAmount = {{ $debt->remaining_amount }};

        if (value && !isNaN(value)) {
            var formatted = new Intl.NumberFormat('vi-VN').format(value);
            var statusText = 'Số tiền: ' + formatted + ' VNĐ';

            if (value < 1) {
                statusText += ' <span class="text-danger">(Số tiền phải lớn hơn 0)</span>';
            } else if (value > remainingAmount) {
                statusText += ' <span class="text-danger">(Vượt quá số tiền còn lại)</span>';
            } else if (value < 1000 && value !== remainingAmount) {
                statusText += ' <span class="text-warning">(Tối thiểu: 1,000 VNĐ hoặc thanh toán đủ ' + new Intl.NumberFormat('vi-VN').format(remainingAmount) + ' VNĐ)</span>';
            } else {
                statusText += ' <span class="text-success">✓</span>';
            }

            statusText += '<br>Số tiền còn lại: {{ number_format($debt->remaining_amount, 0, ",", ".") }} VNĐ';

            $(this).siblings('.form-text').html(statusText);
        } else {
            var defaultHint = 'Số tiền còn lại: {{ number_format($debt->remaining_amount, 0, ",", ".") }} VNĐ<br>';
            @if($debt->remaining_amount < 1000)
                defaultHint += '<span class="text-info">Số tiền còn lại nhỏ hơn 1,000 VNĐ - có thể thanh toán đủ {{ number_format($debt->remaining_amount, 0, ",", ".") }} VNĐ</span>';
            @else
                defaultHint += 'Số tiền tối thiểu: 1,000 VNĐ';
            @endif
            $(this).siblings('.form-text').html(defaultHint);
        }
    });
});
</script>
@endsection
