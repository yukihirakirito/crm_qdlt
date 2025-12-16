@extends('layouts.admin_v1.main')
@push('styles')
<style>
.refund-status-pending { color: #f4516c; }
.refund-status-completed { color: #34bfa3; }
.refund-status-failed { color: #fd397a; }
.refund-method-wallet { color: #5867dd; }
.refund-method-bank { color: #ffb822; }
.refund-method-cash { color: #36a3f7; }
.timeline-item {
    border-left: 3px solid #e5e5e5;
    padding-left: 20px;
    margin-bottom: 20px;
    position: relative;
}
.timeline-item::before {
    content: '';
    position: absolute;
    left: -6px;
    top: 0;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #e5e5e5;
}
.timeline-item.completed::before { background: #34bfa3; }
.timeline-item.processing::before { background: #ffb822; }
.timeline-item.failed::before { background: #fd397a; }
</style>
@endpush
@section('title', 'Chi tiết hoàn tiền')
@section('content')
<div class="kt-container--fluid kt-grid__item kt-grid__item--fluid">
    <!-- Breadcrumb -->
    <div class="kt-subheader kt-grid__item" id="kt_subheader">
        <div class="kt-container--fluid">
            <div class="kt-subheader__main">
                <h3 class="kt-subheader__title">Chi tiết hoàn tiền</h3>
                <span class="kt-subheader__separator kt-subheader__separator--v"></span>
                <div class="kt-subheader__breadcrumbs">
                    <a href="{{ route('admin.home') }}" class="kt-subheader__breadcrumbs-home">
                        <i class="flaticon2-shelter"></i>
                    </a>
                    <span class="kt-subheader__breadcrumbs-separator"></span>
                    <a href="{{ route('admin.debt.refunds.index') }}" class="kt-subheader__breadcrumbs-link">
                        Quản lý hoàn tiền
                    </a>
                    <span class="kt-subheader__breadcrumbs-separator"></span>
                    <span class="kt-subheader__breadcrumbs-link kt-subheader__breadcrumbs-link--active">
                        Chi tiết hoàn tiền #{{ $refund->id }}
                    </span>
                </div>
            </div>
            <div class="kt-subheader__toolbar">
                <div class="kt-subheader__wrapper">
                    <a href="{{ route('admin.debt.refunds.index') }}" class="btn btn-secondary">
                        <i class="la la-arrow-left"></i>
                        Quay lại
                    </a>
                    @if($refund->refund_status === 'failed' && $refund->retry_count < 3)
                    <button type="button" class="btn btn-warning ml-2" onclick="retryRefund()">
                        <i class="la la-refresh"></i>
                        Thử lại hoàn tiền
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Refund Information -->
        <div class="col-lg-8">
            <div class="kt-portlet">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title">
                            <i class="la la-undo"></i>
                            Thông tin hoàn tiền #{{ $refund->id }}
                        </h3>
                    </div>
                    <div class="kt-portlet__head-toolbar">
                        <span class="kt-badge kt-badge--inline kt-badge--{{ $refund->refund_status === 'completed' ? 'success' : ($refund->refund_status === 'failed' ? 'danger' : 'warning') }}">
                            {{ $refund->status_label }}
                        </span>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="40%"><strong>ID hoàn tiền:</strong></td>
                                    <td>#{{ $refund->id }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Mã sinh viên:</strong></td>
                                    <td>{{ $refund->user_code }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Tài khoản:</strong></td>
                                    <td>{{ $refund->user_login }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Công nợ liên quan:</strong></td>
                                    <td>
                                        <a href="{{ route('admin.debt.detail', $refund->debt_id) }}" class="kt-link">
                                            #{{ $refund->debt_id }}
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Số tiền hoàn:</strong></td>
                                    <td class="text-danger kt-font-bold">{{ number_format($refund->refund_amount, 0, ',', '.') }} VNĐ</td>
                                </tr>
                                <tr>
                                    <td><strong>Số tiền gốc:</strong></td>
                                    <td>{{ number_format($refund->original_paid_amount, 0, ',', '.') }} VNĐ</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="40%"><strong>Phương thức:</strong></td>
                                    <td>
                                        <span class="refund-method-{{ $refund->refund_method }}">
                                            <i class="la la-{{ $refund->refund_method === 'wallet' ? 'wallet' : ($refund->refund_method === 'bank_transfer' ? 'university' : 'money') }}"></i>
                                            {{ $refund->method_label }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Người xử lý:</strong></td>
                                    <td>{{ $refund->processed_by ?: 'system' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Ngày xử lý:</strong></td>
                                    <td>{{ $refund->processed_at ? $refund->processed_at->format('d/m/Y H:i:s') : 'N/A' }}</td>
                                </tr>
                                @if($refund->completed_at)
                                <tr>
                                    <td><strong>Ngày hoàn thành:</strong></td>
                                    <td>{{ $refund->completed_at->format('d/m/Y H:i:s') }}</td>
                                </tr>
                                @endif
                                @if($refund->retry_count > 0)
                                <tr>
                                    <td><strong>Số lần thử lại:</strong></td>
                                    <td><span class="kt-badge kt-badge--warning">{{ $refund->retry_count }}</span></td>
                                </tr>
                                @endif
                                @if($refund->transaction_reference)
                                <tr>
                                    <td><strong>Mã giao dịch:</strong></td>
                                    <td><code>{{ $refund->transaction_reference }}</code></td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    @if($refund->refund_reason)
                    <div class="kt-separator kt-separator--space-lg"></div>
                    <h6 class="text-warning">
                        <i class="la la-comment"></i>
                        Lý do hoàn tiền
                    </h6>
                    <div class="alert alert-light">
                        {{ $refund->refund_reason }}
                    </div>
                    @endif

                    @if($refund->notes || $refund->admin_note || $refund->error_message)
                    <div class="kt-separator kt-separator--space-lg"></div>
                    <h6 class="text-info">
                        <i class="la la-sticky-note"></i>
                        Ghi chú & Thông tin bổ sung
                    </h6>
                    @if($refund->notes)
                    <div class="alert alert-info">
                        <strong>Ghi chú hệ thống:</strong><br>
                        {{ $refund->notes }}
                    </div>
                    @endif
                    @if($refund->admin_note)
                    <div class="alert alert-primary">
                        <strong>Ghi chú admin:</strong><br>
                        {{ $refund->admin_note }}
                    </div>
                    @endif
                    @if($refund->error_message)
                    <div class="alert alert-danger">
                        <strong>Lỗi:</strong><br>
                        {{ $refund->error_message }}
                    </div>
                    @endif
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="kt-portlet">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title">
                            <i class="la la-cogs"></i>
                            Thao tác
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="kt-widget4">
                        <div class="kt-widget4__item">
                            <div class="kt-widget4__info">
                                <a href="{{ route('admin.debt.detail', $refund->debt_id) }}" class="kt-widget4__title">
                                    Xem công nợ liên quan
                                </a>
                                <p class="kt-widget4__text">
                                    Xem chi tiết công nợ #{{ $refund->debt_id }}
                                </p>
                            </div>
                            <a href="{{ route('admin.debt.detail', $refund->debt_id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="la la-external-link"></i>
                            </a>
                        </div>
                        
                        @if($refund->user_code)
                        <div class="kt-widget4__item">
                            <div class="kt-widget4__info">
                                <a href="{{ route('admin.wallet.detail', $refund->user_code) }}" class="kt-widget4__title">
                                    Xem ví sinh viên
                                </a>
                                <p class="kt-widget4__text">
                                    Xem ví của {{ $refund->user_code }}
                                </p>
                            </div>
                            <a href="{{ route('admin.wallet.detail', $refund->user_code) }}" class="btn btn-sm btn-outline-info">
                                <i class="la la-wallet"></i>
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Status History -->
            @if($trackingSteps && $trackingSteps->count() > 0)
            <div class="kt-portlet">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title">
                            <i class="la la-history"></i>
                            Lịch sử xử lý
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="timeline">
                        @foreach($trackingSteps as $step)
                        <div class="timeline-item {{ $step->step_status }}">
                            <div class="timeline-content">
                                <h6 class="timeline-title">{{ $step->step_description }}</h6>
                                <p class="timeline-text text-muted">
                                    {{ $step->started_at ? $step->started_at->format('d/m/Y H:i:s') : '' }}
                                    @if($step->processed_by)
                                    - bởi {{ $step->processed_by }}
                                    @endif
                                </p>
                                @if($step->notes)
                                <p class="timeline-notes">{{ $step->notes }}</p>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function retryRefund() {
    if (!confirm('Bạn có chắc chắn muốn thử lại hoàn tiền này?')) {
        return;
    }
    
    $.ajax({
        url: '{{ route("admin.debt.refunds.retry", $refund->id) }}',
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success) {
                toastr.success('Đã gửi yêu cầu thử lại hoàn tiền');
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                toastr.error(response.message || 'Không thể thử lại hoàn tiền');
            }
        },
        error: function() {
            toastr.error('Có lỗi xảy ra khi thử lại hoàn tiền');
        }
    });
}
</script>
@endsection
