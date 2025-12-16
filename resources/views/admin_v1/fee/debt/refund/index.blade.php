@extends('layouts.admin_v1.main')
@push('styles')
<style>
.refund-status-pending { color: #f4516c; }
.refund-status-completed { color: #34bfa3; }
.refund-status-failed { color: #fd397a; }
.refund-method-wallet { color: #5867dd; }
.refund-method-bank { color: #ffb822; }
.refund-method-cash { color: #36a3f7; }
</style>
@endpush
@section('title', 'Quản lý hoàn tiền')
@section('content')
<div class="kt-container--fluid kt-grid__item kt-grid__item--fluid">
    <div class="kt-portlet kt-portlet--mobile">
        <div class="kt-portlet__head kt-portlet__head--lg">
            <div class="kt-portlet__head-label">
                <span class="kt-portlet__head-icon">
                    <i class="la la-undo"></i>
                </span>
                <h3 class="kt-portlet__head-title">
                    Quản lý hoàn tiền
                </h3>
            </div>
            <div class="kt-portlet__head-toolbar">
                <div class="kt-portlet__head-wrapper">
                    <div class="kt-portlet__head-actions">
                        <button type="button" class="btn btn-info btn-elevate btn-icon-sm" onclick="refreshData()">
                            <i class="la la-refresh"></i>
                            Làm mới
                        </button>
                        <button type="button" class="btn btn-success btn-elevate btn-icon-sm" onclick="exportRefunds()">
                            <i class="la la-download"></i>
                            Xuất Excel
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="kt-portlet__body">
            <!-- Filters -->
            <div class="kt-portlet kt-portlet--mobile">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title">
                            <i class="la la-filter text-primary"></i>
                            Bộ lọc tìm kiếm
                        </h3>
                    </div>
                    <div class="kt-portlet__head-toolbar">
                        <div class="kt-portlet__head-actions">
                            <button class="btn btn-outline-secondary btn-sm" onclick="resetFilters()" title="Xóa tất cả bộ lọc">
                                <i class="la la-close"></i> Xóa bộ lọc
                            </button>
                        </div>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <div class="kt-form kt-form--label-right">
                        <div class="row align-items-end">
                            <div class="col-xl-3 col-lg-4 col-md-6 mb-3">
                                <div class="kt-form__group">
                                    <label class="kt-form__label">
                                        <i class="la la-user text-primary"></i> Mã sinh viên:
                                    </label>
                                    <div class="kt-input-icon kt-input-icon--left">
                                        <input type="text" class="form-control" placeholder="VD: SV001, SV002..." id="filter-user-code">
                                        <span class="kt-input-icon__icon kt-input-icon__icon--left">
                                            <span><i class="la la-search"></i></span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-6 mb-3">
                                <div class="kt-form__group">
                                    <label class="kt-form__label">
                                        <i class="la la-flag text-warning"></i> Trạng thái:
                                    </label>
                                    <select class="form-control kt-selectpicker" id="filter-status">
                                        <option value="">🔍 Tất cả trạng thái</option>
                                        <option value="pending">⏳ Đang xử lý</option>
                                        <option value="completed">✅ Đã hoàn thành</option>
                                        <option value="failed">❌ Thất bại</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-6 mb-3">
                                <div class="kt-form__group">
                                    <label class="kt-form__label">
                                        <i class="la la-credit-card text-success"></i> Phương thức:
                                    </label>
                                    <select class="form-control kt-selectpicker" id="filter-method">
                                        <option value="">💳 Tất cả phương thức</option>
                                        <option value="wallet">💰 Ví sinh viên</option>
                                        {{-- <option value="bank_transfer">🏦 Chuyển khoản</option>
                                        <option value="cash">💵 Tiền mặt</option> --}}
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-6 mb-3">
                                <div class="kt-form__group">
                                    <label class="kt-form__label">
                                        <i class="la la-calendar text-info"></i> Từ ngày:
                                    </label>
                                    <input type="date" class="form-control" id="filter-date-from">
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-6 mb-3">
                                <div class="kt-form__group">
                                    <label class="kt-form__label">
                                        <i class="la la-calendar text-info"></i> Đến ngày:
                                    </label>
                                    <input type="date" class="form-control" id="filter-date-to">
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <!-- Summary Info -->
            {{-- <div class="alert alert-light d-flex align-items-center mb-4" id="summary-info" style="display: none;">
                <div class="alert-icon">
                    <i class="flaticon-info kt-font-brand"></i>
                </div>
                <div class="alert-text">
                    <span id="summary-text">Đang tải thông tin...</span>
                </div>
            </div> --}}

            <!-- Data Table -->
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover" id="refunds-table">
                    <thead class="thead-light">
                        <tr>
                            <th width="8%">ID</th>
                            <th width="12%">Mã SV</th>
                            <th width="10%">Công nợ</th>
                            <th width="15%">Số tiền hoàn</th>
                            <th width="12%">Trạng thái</th>
                            <th width="12%">Phương thức</th>
                            <th width="15%">Ngày xử lý</th>
                            <th width="12%">Người xử lý</th>
                            <th width="4%">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody id="refunds-tbody">
                        @if(isset($refunds) && $refunds->count() > 0)
                            @foreach($refunds as $refund)
                            <tr class="refund-row" data-id="{{ $refund->id }}">
                                <td><strong class="text-primary">#{{ $refund->id }}</strong></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="kt-user-card-v2">
                                            <div class="kt-user-card-v2__pic">
                                                <div class="kt-badge kt-badge--xl kt-badge--brand">
                                                    <i class="la la-user"></i>
                                                </div>
                                            </div>
                                            <div class="kt-user-card-v2__details">
                                                <span class="kt-user-card-v2__name">{{ $refund->user_code }}</span>
                                                <span class="kt-user-card-v2__desc">{{ $refund->user_login }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <a href="/admin/debt/{{ $refund->debt_id }}/detail" class="kt-link kt-font-bold">
                                        <i class="la la-file-text-o"></i> #{{ $refund->debt_id }}
                                    </a>
                                </td>
                                <td>
                                    <span class="kt-font-bold text-danger" style="font-size: 1.1em;">
                                        {{ number_format($refund->refund_amount) }} VNĐ
                                    </span>
                                </td>
                                <td>
                                    @if($refund->refund_status == 'completed')
                                        <span class="kt-badge kt-badge--success kt-badge--inline kt-badge--pill">
                                            <i class="la la-check"></i> {{ $refund->status_label }}
                                        </span>
                                    @elseif($refund->refund_status == 'pending')
                                        <span class="kt-badge kt-badge--warning kt-badge--inline kt-badge--pill">
                                            <i class="la la-clock-o"></i> {{ $refund->status_label }}
                                        </span>
                                    @else
                                        <span class="kt-badge kt-badge--danger kt-badge--inline kt-badge--pill">
                                            <i class="la la-times"></i> {{ $refund->status_label }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($refund->refund_method == 'wallet')
                                        <span class="kt-badge kt-badge--brand kt-badge--inline">
                                            <i class="la la-wallet"></i> {{ $refund->method_label }}
                                        </span>
                                    @elseif($refund->refund_method == 'bank_transfer')
                                        <span class="kt-badge kt-badge--info kt-badge--inline">
                                            <i class="la la-bank"></i> {{ $refund->method_label }}
                                        </span>
                                    @else
                                        <span class="kt-badge kt-badge--success kt-badge--inline">
                                            <i class="la la-money"></i> {{ $refund->method_label }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="kt-font-bold">{{ date('d/m/Y H:i', strtotime($refund->processed_at)) }}</span>
                                </td>
                                <td>
                                    <span class="kt-badge kt-badge--dark kt-badge--inline">
                                        <i class="la la-user-circle"></i> {{ $refund->processed_by }}
                                    </span>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-clean btn-icon btn-icon-md" data-toggle="dropdown">
                                            <i class="la la-ellipsis-h"></i>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item" href="#" onclick="viewRefundDetail({{ $refund->id }})">
                                                <i class="la la-eye"></i> Xem chi tiết
                                            </a>
                                            @if($refund->refund_status == 'failed')
                                            <a class="dropdown-item" href="#" onclick="retryRefund({{ $refund->id }})">
                                                <i class="la la-refresh"></i> Thử lại
                                            </a>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <div class="kt-widget kt-widget--user-profile-3">
                                        <div class="kt-widget__top">
                                            <div class="kt-widget__content">
                                                <div class="kt-widget__head">
                                                    <div class="kt-widget__title">
                                                        <h3 class="kt-widget__username">📋 Chưa có dữ liệu hoàn tiền nào</h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div id="pagination-info">
                    <!-- Pagination info will be loaded here -->
                </div>
                <div id="pagination-container">
                    <!-- Pagination will be loaded here -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Refund Detail Modal -->
<div class="modal fade" id="refundDetailModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="la la-undo"></i>
                    Chi tiết hoàn tiền
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="refund-detail-content">
                <div class="text-center">
                    <div class="kt-spinner kt-spinner--v2 kt-spinner--sm kt-spinner--brand"></div>
                    Đang tải chi tiết...
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                <button type="button" class="btn btn-warning" id="retry-refund-btn" style="display: none;">
                    <i class="la la-refresh"></i>
                    Thử lại hoàn tiền
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('js')
<script>
console.log('🚀 Refunds JavaScript loaded successfully!');

let currentPage = 1;
let currentFilters = {};
let selectedRefundId = null;
let searchTimeout;
let originalTestData = []; // Store original data

// Define functions in global scope
window.applyFilters = function() {
    console.log('🔍 applyFilters called');
    currentFilters = {
        user_code: $('#filter-user-code').val().trim(),
        status: $('#filter-status').val(),
        method: $('#filter-method').val(),
        date_from: $('#filter-date-from').val(),
        date_to: $('#filter-date-to').val()
    };

    // Remove empty filters
    Object.keys(currentFilters).forEach(key => {
        if (!currentFilters[key]) {
            delete currentFilters[key];
        }
    });

    console.log('Applying filters:', currentFilters);

    // Show loading state briefly for UX
    $('#refunds-tbody').html(`
        <tr>
            <td colspan="9" class="text-center">
                <div class="kt-spinner kt-spinner--v2 kt-spinner--sm kt-spinner--brand"></div>
                Đang tìm kiếm...
            </td>
        </tr>
    `);

    // Apply filters immediately
    setTimeout(() => {
        filterTestData();
    }, 200);
};

window.resetFilters = function() {
    console.log('🔄 resetFilters called');
    $('#filter-user-code').val('');
    $('#filter-status').val('');
    $('#filter-method').val('');
    $('#filter-date-from').val('');
    $('#filter-date-to').val('');
    currentFilters = {};
    console.log('Filters reset');

    // Reset to original test data
    location.reload();
};

window.viewRefundDetail = function(id) {
    console.log('👁️ viewRefundDetail called with id:', id);
    selectedRefundId = id;

    // Show modal with loading
    $('#refund-detail-content').html(`
        <div class="text-center">
            <div class="kt-spinner kt-spinner--v2 kt-spinner--sm kt-spinner--brand"></div>
            Đang tải chi tiết...
        </div>
    `);
    $('#retry-refund-btn').hide();
    $('#refundDetailModal').modal('show');

    // Find refund in original data
    setTimeout(() => {
        const refund = originalTestData.find(r => r.id == id);
        if (refund) {
            renderRefundDetail(refund);
        } else {
            $('#refund-detail-content').html(`
                <div class="alert alert-danger">
                    <i class="la la-exclamation-triangle"></i>
                    Không tìm thấy thông tin hoàn tiền
                </div>
            `);
        }
    }, 500);
};

window.exportRefunds = function() {
    console.log('📊 exportRefunds called');
    // Check if there are any refunds to export
    const totalRefunds = $('#refunds-tbody tr').length;
    if (totalRefunds === 1 && $('#refunds-tbody tr:first td').attr('colspan')) {
        showError('Không có dữ liệu để xuất');
        return;
    }

    // Show loading state
    const exportBtn = $('button[onclick="exportRefunds()"]');
    const originalText = exportBtn.html();
    exportBtn.html('<i class="la la-spinner la-spin"></i> Đang xuất...').prop('disabled', true);

    // Simulate export process
    setTimeout(() => {
        // Create CSV content
        const csvContent = generateCSVContent();

        // Create and download file
        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        link.setAttribute('href', url);
        link.setAttribute('download', `danh_sach_hoan_tien_${new Date().toISOString().split('T')[0]}.csv`);
        link.style.visibility = 'hidden';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

        // Reset button
        exportBtn.html(originalText).prop('disabled', false);
        showSuccess('Đã xuất file thành công!');
    }, 1500);
};

window.refreshData = function() {
    console.log('🔄 refreshData called');
    location.reload();
};

$(document).ready(function() {
    console.log('Document ready, starting refunds page...');

    // Initialize with test data
    initializeTestData();

    // Add event listeners for filters
    $('#filter-status, #filter-method').on('change', function() {
        applyFilters();
    });

    $('#filter-user-code').on('keyup', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            applyFilters();
        }, 500);
    });

    $('#filter-date-from, #filter-date-to').on('change', function() {
        applyFilters();
    });
});

// Initialize data from server-side rendered data
function initializeTestData() {
    // Extract data from the table that was rendered server-side
    originalTestData = [];

    @if(isset($refunds) && $refunds->count() > 0)
        originalTestData = [
            @foreach($refunds as $refund)
            {
                id: {{ $refund->id }},
                user_code: '{{ $refund->user_code }}',
                user_login: '{{ $refund->user_login ?? $refund->user_code }}',
                debt_id: {{ $refund->debt_id }},
                refund_amount: {{ $refund->refund_amount }},
                refund_status: '{{ $refund->refund_status }}',
                refund_method: '{{ $refund->refund_method }}',
                processed_by: '{{ $refund->processed_by ?? "system" }}',
                processed_at: '{{ $refund->processed_at }}',
                retry_count: {{ $refund->retry_count ?? 0 }},
                notes: '{{ addslashes($refund->notes ?? "") }}',
                method_label: '{{ $refund->method_label }}',
                status_label: '{{ $refund->status_label }}'
            }@if(!$loop->last),@endif
            @endforeach
        ];
    @endif

    console.log('Real data initialized from server:', originalTestData);
}

function loadRefunds(page = 1) {
    currentPage = page;

    const params = {
        page: page,
        per_page: 15,
        ...currentFilters
    };

    // Show loading
    $('#refunds-tbody').html(`
        <tr>
            <td colspan="9" class="text-center">
                <div class="kt-spinner kt-spinner--v2 kt-spinner--sm kt-spinner--brand"></div>
                Đang tải dữ liệu...
            </td>
        </tr>
    `);

    console.log('Making AJAX request to:', '/admin/debt/refunds/data', 'with params:', params);

    $.ajax({
        url: '/admin/debt/refunds/data',
        method: 'GET',
        data: params,
        dataType: 'json',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            console.log('AJAX response received:', response);
            if (response.success) {
                renderRefundsTable(response.data.data);
                renderPagination(response.data);
                updateSummaryInfo(response.data);
            } else {
                console.error('Response indicates failure:', response);
                showError('Không thể tải danh sách hoàn tiền');
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX error:', {
                status: xhr.status,
                statusText: xhr.statusText,
                responseText: xhr.responseText,
                error: error
            });
            showError('Có lỗi xảy ra khi tải dữ liệu');
            $('#refunds-tbody').html(`
                <tr>
                    <td colspan="9" class="text-center text-danger">
                        <i class="la la-exclamation-triangle"></i>
                        Không thể tải dữ liệu (Status: ${xhr.status})
                    </td>
                </tr>
            `);
        }
    });
}

function renderRefundsTable(refunds) {
    const tbody = $('#refunds-tbody');
    tbody.empty();

    if (!refunds || refunds.length === 0) {
        const hasFilters = Object.keys(currentFilters).length > 0;
        const message = hasFilters
            ? '🔍 Không tìm thấy hoàn tiền nào phù hợp với bộ lọc'
            : '📋 Chưa có dữ liệu hoàn tiền nào';

        tbody.append(`
            <tr>
                <td colspan="9" class="text-center text-muted py-5">
                    <div class="kt-widget kt-widget--user-profile-3">
                        <div class="kt-widget__top">
                            <div class="kt-widget__content">
                                <div class="kt-widget__head">
                                    <div class="kt-widget__title">
                                        <h3 class="kt-widget__username">${message}</h3>
                                    </div>
                                </div>
                                ${hasFilters ? `
                                <div class="kt-widget__subhead">
                                    <small>Thử thay đổi bộ lọc hoặc <a href="#" onclick="resetFilters()" class="kt-link">xóa tất cả bộ lọc</a></small>
                                </div>
                                ` : ''}
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
        `);
        return;
    }

    refunds.forEach(refund => {
        const statusBadge = getStatusBadge(refund.refund_status);
        const methodBadge = getMethodBadge(refund.refund_method);

        const row = `
            <tr class="refund-row" data-id="${refund.id}">
                <td><strong class="text-primary">#${refund.id}</strong></td>
                <td>
                    <div class="d-flex align-items-center">
                        <div class="kt-user-card-v2">
                            <div class="kt-user-card-v2__pic">
                                <div class="kt-badge kt-badge--xl kt-badge--brand">
                                    <i class="la la-user"></i>
                                </div>
                            </div>
                            <div class="kt-user-card-v2__details">
                                <span class="kt-user-card-v2__name">${refund.user_code}</span>
                                <span class="kt-user-card-v2__desc">${refund.user_login}</span>
                            </div>
                        </div>
                    </div>
                </td>
                <td>
                    <a href="/admin/debt/${refund.debt_id}/detail" class="kt-link kt-font-bold">
                        <i class="la la-file-text-o"></i> #${refund.debt_id}
                    </a>
                </td>
                <td>
                    <span class="kt-font-bold text-danger" style="font-size: 1.1em;">
                        ${formatCurrency(refund.refund_amount)}
                    </span>
                </td>
                <td>${statusBadge}</td>
                <td>${methodBadge}</td>
                <td>
                    <span class="kt-font-bold">${formatDateTime(refund.processed_at)}</span>
                </td>
                <td>
                    <span class="kt-badge kt-badge--dark kt-badge--inline">
                        <i class="la la-user-circle"></i> ${refund.processed_by || 'system'}
                    </span>
                </td>
                <td>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-clean btn-icon btn-icon-md" data-toggle="dropdown">
                            <i class="la la-ellipsis-h"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="#" onclick="viewRefundDetail(${refund.id})">
                                <i class="la la-eye"></i> Xem chi tiết
                            </a>
                            ${refund.refund_status === 'failed' ? `
                            <a class="dropdown-item" href="#" onclick="retryRefund(${refund.id})">
                                <i class="la la-refresh"></i> Thử lại
                            </a>
                            ` : ''}
                        </div>
                    </div>
                </td>
            </tr>
        `;
        tbody.append(row);
    });
}

function getStatusClass(status) {
    const classes = {
        'pending': 'kt-badge--warning',
        'completed': 'kt-badge--success',
        'failed': 'kt-badge--danger'
    };
    return classes[status] || 'kt-badge--dark';
}

function getStatusBadge(status) {
    const badges = {
        'completed': '<span class="kt-badge kt-badge--success kt-badge--inline kt-badge--pill"><i class="la la-check"></i> Đã hoàn thành</span>',
        'pending': '<span class="kt-badge kt-badge--warning kt-badge--inline kt-badge--pill"><i class="la la-clock-o"></i> Đang xử lý</span>',
        'failed': '<span class="kt-badge kt-badge--danger kt-badge--inline kt-badge--pill"><i class="la la-times"></i> Thất bại</span>'
    };
    return badges[status] || '<span class="kt-badge kt-badge--dark kt-badge--inline kt-badge--pill">Không xác định</span>';
}

function getMethodBadge(method) {
    const badges = {
        'wallet': '<span class="kt-badge kt-badge--brand kt-badge--inline"><i class="la la-wallet"></i> Ví sinh viên</span>',
        'bank_transfer': '<span class="kt-badge kt-badge--info kt-badge--inline"><i class="la la-bank"></i> Chuyển khoản</span>',
        'cash': '<span class="kt-badge kt-badge--success kt-badge--inline"><i class="la la-money"></i> Tiền mặt</span>'
    };
    return badges[method] || '<span class="kt-badge kt-badge--dark kt-badge--inline">Không xác định</span>';
}

function getStatusLabel(status) {
    const labels = {
        'pending': 'Đang xử lý',
        'completed': 'Đã hoàn thành',
        'failed': 'Thất bại'
    };
    return labels[status] || 'Không xác định';
}

function getMethodClass(method) {
    const classes = {
        'wallet': 'refund-method-wallet',
        'bank_transfer': 'refund-method-bank',
        'cash': 'refund-method-cash'
    };
    return classes[method] || '';
}

function getMethodIcon(method) {
    const icons = {
        'wallet': 'la la-wallet',
        'bank_transfer': 'la la-university',
        'cash': 'la la-money'
    };
    return icons[method] || 'la la-question';
}

function getMethodLabel(method) {
    const labels = {
        'wallet': 'Ví sinh viên',
        'bank_transfer': 'Chuyển khoản',
        'cash': 'Tiền mặt'
    };
    return labels[method] || 'Không xác định';
}

function formatCurrency(amount) {
    return new Intl.NumberFormat('vi-VN', {
        style: 'currency',
        currency: 'VND',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(amount);
}

function formatDateTime(dateString) {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    const day = date.getDate().toString().padStart(2, '0');
    const month = (date.getMonth() + 1).toString().padStart(2, '0');
    const year = date.getFullYear();
    const hours = date.getHours().toString().padStart(2, '0');
    const minutes = date.getMinutes().toString().padStart(2, '0');
    return `${day}/${month}/${year} ${hours}:${minutes}`;
}

function updateSummaryInfo(data) {
    const total = data.total || 0;
    const currentPage = data.current_page || 1;
    const perPage = data.per_page || 15;
    const from = data.from || 0;
    const to = data.to || 0;

    if (total > 0) {
        $('#summary-info').show();
        const hasFilters = Object.keys(currentFilters).length > 0;
        const filterText = hasFilters ? ' (đã lọc)' : '';
        $('#summary-text').text(`Hiển thị ${from}-${to} trong tổng số ${total} hoàn tiền${filterText}`);
    } else {
        $('#summary-info').hide();
    }

    // Update pagination info
    if (data.last_page > 1) {
        $('#pagination-info').html(`
            <span class="text-muted">
                Trang ${currentPage} / ${data.last_page}
            </span>
        `);
    } else {
        $('#pagination-info').empty();
    }
}

// Function to filter test data
function filterTestData() {
    console.log('Filtering data with filters:', currentFilters);
    console.log('Original data:', originalTestData);

    // Apply filters to original data
    let filteredData = originalTestData.filter(refund => {
        // Filter by user code
        if (currentFilters.user_code && !refund.user_code.toLowerCase().includes(currentFilters.user_code.toLowerCase())) {
            console.log(`Filtering out ${refund.user_code} - doesn't match ${currentFilters.user_code}`);
            return false;
        }

        // Filter by status
        if (currentFilters.status && refund.refund_status !== currentFilters.status) {
            console.log(`Filtering out ${refund.user_code} - status ${refund.refund_status} doesn't match ${currentFilters.status}`);
            return false;
        }

        // Filter by method
        if (currentFilters.method && refund.refund_method !== currentFilters.method) {
            console.log(`Filtering out ${refund.user_code} - method ${refund.refund_method} doesn't match ${currentFilters.method}`);
            return false;
        }

        // Filter by date range (simplified for demo)
        if (currentFilters.date_from || currentFilters.date_to) {
            const refundDate = new Date(refund.processed_at);

            if (currentFilters.date_from) {
                const fromDate = new Date(currentFilters.date_from);
                if (refundDate < fromDate) {
                    console.log(`Filtering out ${refund.user_code} - date ${refund.processed_at} before ${currentFilters.date_from}`);
                    return false;
                }
            }

            if (currentFilters.date_to) {
                const toDate = new Date(currentFilters.date_to);
                toDate.setHours(23, 59, 59, 999); // End of day
                if (refundDate > toDate) {
                    console.log(`Filtering out ${refund.user_code} - date ${refund.processed_at} after ${currentFilters.date_to}`);
                    return false;
                }
            }
        }

        return true;
    });

    console.log('Filtered data result:', filteredData);
    renderRefundsTable(filteredData);

    // Update summary
    updateFilterSummary(filteredData.length, originalTestData.length);
}

// Update filter summary
function updateFilterSummary(filteredCount, totalCount) {
    const hasFilters = Object.keys(currentFilters).length > 0;
    const summaryDiv = $('#summary-info');

    if (hasFilters) {
        const summaryText = `Hiển thị ${filteredCount} / ${totalCount} hoàn tiền`;
        $('#summary-text').html(`
            <strong>${summaryText}</strong>
            ${filteredCount === 0 ? '<br><small class="text-muted">Không tìm thấy kết quả phù hợp với bộ lọc</small>' : ''}
        `);
        summaryDiv.removeClass('alert-light').addClass('alert-info').show();
    } else {
        summaryDiv.hide();
    }
}

function renderRefundsTable(refunds) {
    const tbody = $('#refunds-tbody');
    tbody.empty();

    if (!refunds || refunds.length === 0) {
        const hasFilters = Object.keys(currentFilters).length > 0;
        const message = hasFilters
            ? '🔍 Không tìm thấy hoàn tiền nào phù hợp với bộ lọc'
            : '📋 Chưa có dữ liệu hoàn tiền nào';

        tbody.append(`
            <tr>
                <td colspan="9" class="text-center text-muted py-5">
                    <div class="kt-widget kt-widget--user-profile-3">
                        <div class="kt-widget__top">
                            <div class="kt-widget__content">
                                <div class="kt-widget__head">
                                    <div class="kt-widget__title">
                                        <h3 class="kt-widget__username">${message}</h3>
                                    </div>
                                </div>
                                ${hasFilters ? `
                                <div class="kt-widget__subhead">
                                    <small>Thử thay đổi bộ lọc hoặc <a href="#" onclick="resetFilters()" class="kt-link">xóa tất cả bộ lọc</a></small>
                                </div>
                                ` : ''}
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
        `);
        return;
    }

    refunds.forEach(refund => {
        const statusBadge = getStatusBadge(refund.refund_status);
        const methodBadge = getMethodBadge(refund.refund_method);

        const row = `
            <tr class="refund-row" data-id="${refund.id}">
                <td><strong class="text-primary">#${refund.id}</strong></td>
                <td>
                    <div class="d-flex align-items-center">
                        <div class="kt-user-card-v2">
                            <div class="kt-user-card-v2__pic">
                                <div class="kt-badge kt-badge--xl kt-badge--brand">
                                    <i class="la la-user"></i>
                                </div>
                            </div>
                            <div class="kt-user-card-v2__details">
                                <span class="kt-user-card-v2__name">${refund.user_code}</span>
                                <span class="kt-user-card-v2__desc">${refund.user_login}</span>
                            </div>
                        </div>
                    </div>
                </td>
                <td>
                    <a href="/admin/debt/${refund.debt_id}/detail" class="kt-link kt-font-bold">
                        <i class="la la-file-text-o"></i> #${refund.debt_id}
                    </a>
                </td>
                <td>
                    <span class="kt-font-bold text-danger" style="font-size: 1.1em;">
                        ${formatCurrency(refund.refund_amount)}
                    </span>
                </td>
                <td>${statusBadge}</td>
                <td>${methodBadge}</td>
                <td>
                    <span class="kt-font-bold">${formatDateTime(refund.processed_at)}</span>
                </td>
                <td>
                    <span class="kt-badge kt-badge--dark kt-badge--inline">
                        <i class="la la-user-circle"></i> ${refund.processed_by || 'system'}
                    </span>
                </td>
                <td>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-clean btn-icon btn-icon-md" data-toggle="dropdown">
                            <i class="la la-ellipsis-h"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="#" onclick="viewRefundDetail(${refund.id})">
                                <i class="la la-eye"></i> Xem chi tiết
                            </a>
                            ${refund.refund_status === 'failed' ? `
                            <a class="dropdown-item" href="#" onclick="retryRefund(${refund.id})">
                                <i class="la la-refresh"></i> Thử lại
                            </a>
                            ` : ''}
                        </div>
                    </div>
                </td>
            </tr>
        `;
        tbody.append(row);
    });
}

function getStatusBadge(status) {
    const badges = {
        'completed': '<span class="kt-badge kt-badge--success kt-badge--inline kt-badge--pill"><i class="la la-check"></i> Đã hoàn thành</span>',
        'pending': '<span class="kt-badge kt-badge--warning kt-badge--inline kt-badge--pill"><i class="la la-clock-o"></i> Đang xử lý</span>',
        'failed': '<span class="kt-badge kt-badge--danger kt-badge--inline kt-badge--pill"><i class="la la-times"></i> Thất bại</span>'
    };
    return badges[status] || '<span class="kt-badge kt-badge--dark kt-badge--inline kt-badge--pill">Không xác định</span>';
}

function getMethodBadge(method) {
    const badges = {
        'wallet': '<span class="kt-badge kt-badge--brand kt-badge--inline"><i class="la la-wallet"></i> Ví sinh viên</span>',
        'bank_transfer': '<span class="kt-badge kt-badge--info kt-badge--inline"><i class="la la-bank"></i> Chuyển khoản</span>',
        'cash': '<span class="kt-badge kt-badge--success kt-badge--inline"><i class="la la-money"></i> Tiền mặt</span>'
    };
    return badges[method] || '<span class="kt-badge kt-badge--dark kt-badge--inline">Không xác định</span>';
}

function formatCurrency(amount) {
    return new Intl.NumberFormat('vi-VN', {
        style: 'currency',
        currency: 'VND',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(amount);
}

function formatDateTime(dateString) {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    const day = date.getDate().toString().padStart(2, '0');
    const month = (date.getMonth() + 1).toString().padStart(2, '0');
    const year = date.getFullYear();
    const hours = date.getHours().toString().padStart(2, '0');
    const minutes = date.getMinutes().toString().padStart(2, '0');
    return `${day}/${month}/${year} ${hours}:${minutes}`;
}

function generateCSVContent() {
    const headers = ['ID', 'Mã sinh viên', 'Tên đăng nhập', 'ID công nợ', 'Số tiền hoàn (VNĐ)', 'Trạng thái', 'Phương thức', 'Người xử lý', 'Thời gian xử lý', 'Ghi chú'];
    let csvContent = '\uFEFF' + headers.join(',') + '\n'; // \uFEFF for UTF-8 BOM

    // Get currently displayed data (filtered or all)
    const currentData = getCurrentDisplayedData();

    currentData.forEach(refund => {
        const row = [
            refund.id,
            refund.user_code,
            refund.user_login,
            refund.debt_id,
            new Intl.NumberFormat('vi-VN').format(refund.refund_amount),
            getStatusText(refund.refund_status),
            getMethodText(refund.refund_method),
            refund.processed_by || 'system',
            formatDateTime(refund.processed_at),
            refund.notes || ''
        ];
        csvContent += row.map(field => `"${String(field).replace(/"/g, '""')}"`).join(',') + '\n';
    });

    return csvContent;
}

function getCurrentDisplayedData() {
    // If filters are applied, return filtered data
    if (Object.keys(currentFilters).length > 0) {
        return originalTestData.filter(refund => {
            // Apply same filter logic
            if (currentFilters.user_code && !refund.user_code.toLowerCase().includes(currentFilters.user_code.toLowerCase())) {
                return false;
            }
            if (currentFilters.status && refund.refund_status !== currentFilters.status) {
                return false;
            }
            if (currentFilters.method && refund.refund_method !== currentFilters.method) {
                return false;
            }
            if (currentFilters.date_from || currentFilters.date_to) {
                const refundDate = new Date(refund.processed_at);
                if (currentFilters.date_from) {
                    const fromDate = new Date(currentFilters.date_from);
                    if (refundDate < fromDate) return false;
                }
                if (currentFilters.date_to) {
                    const toDate = new Date(currentFilters.date_to);
                    toDate.setHours(23, 59, 59, 999);
                    if (refundDate > toDate) return false;
                }
            }
            return true;
        });
    }
    // Return all data if no filters
    return originalTestData;
}

function getStatusText(status) {
    const statusMap = {
        'completed': 'Đã hoàn thành',
        'pending': 'Đang xử lý',
        'failed': 'Thất bại'
    };
    return statusMap[status] || 'Không xác định';
}

function getMethodText(method) {
    const methodMap = {
        'wallet': 'Ví sinh viên',
        'bank_transfer': 'Chuyển khoản',
        'cash': 'Tiền mặt'
    };
    return methodMap[method] || 'Không xác định';
}

function renderRefundDetail(refund) {
    const statusBadge = getStatusBadge(refund.refund_status);
    const methodBadge = getMethodBadge(refund.refund_method);

    const content = `
        <div class="kt-widget kt-widget--user-profile-3">
            <div class="kt-widget__top">
                <div class="kt-widget__content">
                    <div class="kt-widget__head">
                        <div class="kt-widget__title">
                            <h3 class="kt-widget__username">Chi tiết hoàn tiền #${refund.id}</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="kt-widget__bottom">
                <div class="kt-widget__item">
                    <div class="kt-widget__icon">
                        <i class="la la-user"></i>
                    </div>
                    <div class="kt-widget__details">
                        <span class="kt-widget__title">Sinh viên</span>
                        <span class="kt-widget__value">${refund.user_code} - ${refund.user_login}</span>
                    </div>
                </div>
                <div class="kt-widget__item">
                    <div class="kt-widget__icon">
                        <i class="la la-file-text-o"></i>
                    </div>
                    <div class="kt-widget__details">
                        <span class="kt-widget__title">Công nợ</span>
                        <span class="kt-widget__value">#${refund.debt_id}</span>
                    </div>
                </div>
                <div class="kt-widget__item">
                    <div class="kt-widget__icon">
                        <i class="la la-money"></i>
                    </div>
                    <div class="kt-widget__details">
                        <span class="kt-widget__title">Số tiền hoàn</span>
                        <span class="kt-widget__value text-danger kt-font-bold">${formatCurrency(refund.refund_amount)}</span>
                    </div>
                </div>
                <div class="kt-widget__item">
                    <div class="kt-widget__icon">
                        <i class="la la-flag"></i>
                    </div>
                    <div class="kt-widget__details">
                        <span class="kt-widget__title">Trạng thái</span>
                        <span class="kt-widget__value">${statusBadge}</span>
                    </div>
                </div>
                <div class="kt-widget__item">
                    <div class="kt-widget__icon">
                        <i class="la la-credit-card"></i>
                    </div>
                    <div class="kt-widget__details">
                        <span class="kt-widget__title">Phương thức</span>
                        <span class="kt-widget__value">${methodBadge}</span>
                    </div>
                </div>
                <div class="kt-widget__item">
                    <div class="kt-widget__icon">
                        <i class="la la-user-circle"></i>
                    </div>
                    <div class="kt-widget__details">
                        <span class="kt-widget__title">Người xử lý</span>
                        <span class="kt-widget__value">${refund.processed_by}</span>
                    </div>
                </div>
                <div class="kt-widget__item">
                    <div class="kt-widget__icon">
                        <i class="la la-calendar"></i>
                    </div>
                    <div class="kt-widget__details">
                        <span class="kt-widget__title">Thời gian xử lý</span>
                        <span class="kt-widget__value">${formatDateTime(refund.processed_at)}</span>
                    </div>
                </div>
                ${refund.notes ? `
                <div class="kt-widget__item">
                    <div class="kt-widget__icon">
                        <i class="la la-comment"></i>
                    </div>
                    <div class="kt-widget__details">
                        <span class="kt-widget__title">Ghi chú</span>
                        <span class="kt-widget__value">${refund.notes}</span>
                    </div>
                </div>
                ` : ''}
            </div>
        </div>
    `;

    $('#refund-detail-content').html(content);

    // Show retry button if failed
    if (refund.refund_status === 'failed') {
        $('#retry-refund-btn').show();
    } else {
        $('#retry-refund-btn').hide();
    }
}

function showError(message) {
    toastr.error(message, 'Lỗi');
}

function showSuccess(message) {
    toastr.success(message, 'Thành công');
}
</script>
@endsection
