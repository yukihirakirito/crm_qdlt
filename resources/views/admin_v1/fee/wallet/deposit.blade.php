@extends('layouts.admin_v1.main')

@section('title', 'Nạp tiền vào ví sinh viên')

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
                            Nạp tiền vào ví sinh viên
                            <span class="kt-portlet__head-desc">
                                Thêm tiền vào ví điện tử
                            </span>
                        </h3>
                    </div>
                    <div class="kt-portlet__head-toolbar">
                        <div class="kt-portlet__head-wrapper">
                            <div class="kt-portlet__head-actions">
                                <a href="{{ route('admin.wallet.list') }}" class="btn btn-clean btn-icon-sm">
                                    <i class="la la-long-arrow-left"></i>
                                    Quay lại
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--begin::Form-->
                <form class="kt-form kt-form--label-right" method="POST" action="{{ route('admin.wallet.deposit', $wallet->id) }}">
                    @csrf
                    <div class="kt-portlet__body">
                        <!-- Thông tin ví -->
                        <div class="kt-section kt-section--first">
                            <h3 class="kt-section__title">Thông tin ví sinh viên</h3>
                            <div class="kt-section__body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="kt-widget24">
                                            <div class="kt-widget24__details">
                                                <div class="kt-widget24__info">
                                                    <h4 class="kt-widget24__title">Mã sinh viên</h4>
                                                    <span class="kt-widget24__desc kt-font-brand">{{ $wallet->user_code }}</span>
                                                </div>
                                                <div class="kt-widget24__action">
                                                    <span class="kt-badge kt-badge--info kt-badge--inline">SV</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="kt-widget24">
                                            <div class="kt-widget24__details">
                                                <div class="kt-widget24__info">
                                                    <h4 class="kt-widget24__title">Tài khoản</h4>
                                                    <span class="kt-widget24__desc">{{ $wallet->user_login }}</span>
                                                </div>
                                                <div class="kt-widget24__action">
                                                    <span class="kt-badge kt-badge--success kt-badge--inline">@</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="kt-widget24">
                                            <div class="kt-widget24__details">
                                                <div class="kt-widget24__info">
                                                    <h4 class="kt-widget24__title">Số dư hiện tại</h4>
                                                    <span class="kt-widget24__desc kt-font-success">{{ number_format($wallet->balance) }} VNĐ</span>
                                                </div>
                                                <div class="kt-widget24__action">
                                                    <span class="kt-badge kt-badge--warning kt-badge--inline">💰</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="kt-separator kt-separator--border-dashed kt-separator--space-lg"></div>

                        <!-- Form nạp tiền -->
                        <div class="kt-section">
                            <h3 class="kt-section__title">Thông tin nạp tiền</h3>
                            <div class="kt-section__body">
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 col-form-label">
                                        <i class="la la-money kt-font-success"></i>
                                        Số tiền nạp <span class="text-danger">*</span>
                                    </label>
                                    <div class="col-lg-9 col-xl-6">
                                        <div class="kt-input-icon">
                                            <input type="number" class="form-control @error('amount') is-invalid @enderror" name="amount" placeholder="Nhập số tiền (tối thiểu 1,000 VNĐ)" min="1000" required>
                                            <span class="kt-input-icon__icon kt-input-icon__icon--right">
                                                <span><i class="la la-money"></i></span>
                                            </span>
                                        </div>
                                        @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <span class="form-text text-muted">Số tiền tối thiểu là 1,000 VNĐ</span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 col-form-label">
                                        <i class="la la-credit-card kt-font-info"></i>
                                        Phương thức thanh toán <span class="text-danger">*</span>
                                    </label>
                                    <div class="col-lg-9 col-xl-6">
                                        <select class="form-control kt-selectpicker @error('payment_method') is-invalid @enderror" name="payment_method" required data-size="7">
                                            <option value="">-- Chọn phương thức thanh toán --</option>
                                            <option value="cash" data-icon="la la-money">💵 Tiền mặt</option>
                                            <option value="bank_transfer" data-icon="la la-university">🏦 Chuyển khoản ngân hàng</option>
                                            <option value="card" data-icon="la la-credit-card">💳 Thẻ tín dụng/ghi nợ</option>
                                            <option value="e_wallet" data-icon="la la-mobile">📱 Ví điện tử</option>
                                        </select>
                                        @error('payment_method')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 col-form-label">
                                        <i class="la la-file-text-o kt-font-warning"></i>
                                        Mã hóa đơn/Giao dịch
                                    </label>
                                    <div class="col-lg-9 col-xl-6">
                                        <div class="kt-input-icon">
                                            <input type="text" class="form-control @error('invoice_id') is-invalid @enderror" name="invoice_id" placeholder="Nhập mã hóa đơn hoặc mã giao dịch">
                                            <span class="kt-input-icon__icon kt-input-icon__icon--right">
                                                <span><i class="la la-file-text-o"></i></span>
                                            </span>
                                        </div>
                                        @error('invoice_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <span class="form-text text-muted">Mã tham chiếu để tra cứu giao dịch (không bắt buộc)</span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xl-3 col-lg-3 col-form-label">
                                        <i class="la la-edit kt-font-brand"></i>
                                        Mô tả giao dịch
                                    </label>
                                    <div class="col-lg-9 col-xl-6">
                                        <textarea class="form-control @error('description') is-invalid @enderror" name="description" rows="3" placeholder="Nhập mô tả cho giao dịch này..."></textarea>
                                        @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <span class="form-text text-muted">Mô tả chi tiết về mục đích nạp tiền</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="kt-portlet__foot">
                        <div class="kt-form__actions">
                            <div class="row">
                                <div class="col-lg-3 col-xl-3"></div>
                                <div class="col-lg-9 col-xl-9">
                                    <button type="submit" class="btn btn-success btn-elevate btn-icon-sm">
                                        <i class="la la-check"></i>
                                        Xác nhận nạp tiền
                                    </button>
                                    <a href="{{ route('admin.wallet.list') }}" class="btn btn-secondary btn-elevate btn-icon-sm">
                                        <i class="la la-arrow-left"></i>
                                        Quay lại danh sách
                                    </a>
                                    <a href="{{ route('admin.wallet.transactions', $wallet->id) }}" class="btn btn-info btn-elevate btn-icon-sm">
                                        <i class="la la-history"></i>
                                        Xem lịch sử
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <!--end::Form-->
            </div>
            <!--end::Portlet-->
        </div>
    </div>
</div>
@endsection
