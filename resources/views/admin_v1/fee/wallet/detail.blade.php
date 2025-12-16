@extends('layouts.admin_v1.main')

@section('title', 'Chi tiết ví sinh viên')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">Chi tiết ví sinh viên</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.wallet.list') }}">Quản lý ví</a></li>
                            <li class="breadcrumb-item active">{{ $user->user_code }}</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="{{ route('admin.wallet.detail.export', $user->user_code) }}?start_date={{ $startDate }}&end_date={{ $endDate }}"
                       class="btn btn-success">
                        <i class="fas fa-download"></i> Export Excel
                    </a>
                    <a href="{{ route('admin.wallet.list') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Quay lại
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Thông tin sinh viên và ví -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user"></i> Thông tin sinh viên
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td width="40%"><strong>Mã sinh viên:</strong></td>
                            <td>{{ $user->user_code }}</td>
                        </tr>
                        <tr>
                            <td><strong>Tài khoản:</strong></td>
                            <td>{{ $user->user_login }}</td>
                        </tr>
                        <tr>
                            <td><strong>Họ tên:</strong></td>
                            <td>{{ $user->user_surname }} {{ $user->user_middlename }} {{ $user->user_givenname }}</td>
                        </tr>
                        <tr>
                            <td><strong>Email:</strong></td>
                            <td>{{ $user->user_email }}</td>
                        </tr>
                        <tr>
                            <td><strong>Khóa học:</strong></td>
                            <td>{{ $user->grade_create }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-wallet"></i> Thông tin ví
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 text-center mb-3">
                            <h2 class="text-success mb-0">
                                {{ number_format($wallet->balance, 0, ',', '.') }} VNĐ
                            </h2>
                            <small class="text-muted">Số dư hiện tại</small>
                        </div>
                    </div>
                    <table class="table table-borderless">
                        <tr>
                            <td width="40%"><strong>Trạng thái:</strong></td>
                            <td>
                                @if($wallet->is_locked)
                                    <span class="badge badge-danger">
                                        <i class="fas fa-lock"></i> Đã khóa
                                    </span>
                                @else
                                    <span class="badge badge-success">
                                        <i class="fas fa-unlock"></i> Hoạt động
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @if($wallet->is_locked && $wallet->lock_reason)
                        <tr>
                            <td><strong>Lý do khóa:</strong></td>
                            <td>{{ $wallet->lock_reason }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td><strong>Ngày tạo:</strong></td>
                            <td>{{ $wallet->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Thống kê tổng quan -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $statistics['total_transactions'] }}</h4>
                            <small>Tổng giao dịch</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-exchange-alt fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ number_format($statistics['total_deposits'], 0, ',', '.') }}</h4>
                            <small>Tổng nạp (VNĐ)</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-plus-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ number_format($statistics['total_withdrawals'], 0, ',', '.') }}</h4>
                            <small>Tổng chi (VNĐ)</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-minus-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $statistics['deposit_count'] }}</h4>
                            <small>Lần nạp tiền</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-arrow-up fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Biểu đồ thống kê -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-line"></i> Biểu đồ giao dịch 6 tháng gần nhất
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="transactionChart" height="100"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-pie"></i> Theo nguồn giao dịch
                    </h5>
                </div>
                <div class="card-body">
                    @foreach($sourceStats as $stat)
                    <div class="mb-2">
                        <div class="d-flex justify-content-between">
                            <span>{{ $stat->source_type }}</span>
                            <span>{{ $stat->count }} GD</span>
                        </div>
                        <div class="progress" style="height: 5px;">
                            <div class="progress-bar" style="width: {{ $statistics['total_transactions'] > 0 ? ($stat->count / $statistics['total_transactions']) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Bộ lọc -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET" class="row align-items-end">
                        <div class="col-md-3">
                            <label for="start_date">Từ ngày:</label>
                            <input type="date" class="form-control" name="start_date" value="{{ $startDate }}">
                        </div>
                        <div class="col-md-3">
                            <label for="end_date">Đến ngày:</label>
                            <input type="date" class="form-control" name="end_date" value="{{ $endDate }}">
                        </div>
                        <div class="col-md-2">
                            <label for="limit">Hiển thị:</label>
                            <select class="form-control" name="limit">
                                <option value="25" {{ $limit == 25 ? 'selected' : '' }}>25</option>
                                <option value="50" {{ $limit == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ $limit == 100 ? 'selected' : '' }}>100</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter"></i> Lọc
                            </button>
                            <a href="{{ route('admin.wallet.detail', $user->user_code) }}" class="btn btn-secondary">
                                <i class="fas fa-undo"></i> Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Lịch sử giao dịch -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-history"></i> Lịch sử giao dịch thống nhất
                        <span class="badge badge-info">{{ $transactions->total() }} giao dịch</span>
                    </h5>
                </div>
                <div class="card-body">
                    @if($transactions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Thời gian</th>
                                    <th>Loại GD</th>
                                    <th>Nguồn</th>
                                    <th>Số tiền</th>
                                    <th>Số dư sau GD</th>
                                    <th>Phương thức</th>
                                    <th>Mô tả</th>
                                    <th>Trạng thái</th>
                                    <th>Nguồn dữ liệu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transactions as $index => $transaction)
                                <tr>
                                    <td>{{ $transactions->firstItem() + $index }}</td>
                                    <td>
                                        {{ $transaction->processed_at ? $transaction->processed_at->format('d/m/Y H:i') : '' }}
                                    </td>
                                    <td>
                                        @php
                                            $typeColors = [
                                                'deposit' => 'success',
                                                'withdraw' => 'danger',
                                                'payment' => 'warning',
                                                'refund' => 'info',
                                                'transfer' => 'primary',
                                                'adjustment' => 'secondary'
                                            ];
                                            $typeColor = $typeColors[$transaction->type] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $typeColor }}">
                                            {{ $transaction->type_name }}
                                        </span>
                                    </td>
                                    <td>
                                        <small>{{ $transaction->reference_type ?? '-' }}</small>
                                        @if($transaction->reference_id)
                                            <br><small class="text-muted">#{{ $transaction->reference_id }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="font-weight-bold {{ in_array($transaction->type, ['deposit', 'refund']) ? 'text-success' : 'text-danger' }}">
                                            {{ number_format($transaction->amount, 0, ',', '.') }} VNĐ
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-primary">
                                            {{ number_format($transaction->balance_after, 0, ',', '.') }} VNĐ
                                        </span>
                                    </td>
                                    <td>
                                        {{ $transaction->payment_method ?? '-' }}
                                    </td>
                                    <td>
                                        <span title="{{ $transaction->description }}">
                                            {{ Str::limit($transaction->description, 30) }}
                                        </span>
                                        @if($transaction->source == 'activity_log' && isset($transaction->metadata['debt_id']))
                                            <br><small class="text-info">
                                                <i class="fas fa-link"></i> Công nợ #{{ $transaction->metadata['debt_id'] }}
                                            </small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-success">Hoàn thành</span>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $transaction->source == 'activity_log' ? 'Activity Log' : '' }}
                                        </small>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $transactions->appends(request()->query())->links() }}
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Không có giao dịch nào trong khoảng thời gian này</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>


</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Biểu đồ giao dịch
const ctx = document.getElementById('transactionChart').getContext('2d');
const monthlyData = @json($monthlyStats);

new Chart(ctx, {
    type: 'line',
    data: {
        labels: monthlyData.map(item => item.month),
        datasets: [{
            label: 'Nạp tiền',
            data: monthlyData.map(item => item.deposits),
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.1
        }, {
            label: 'Chi tiêu',
            data: monthlyData.map(item => item.withdrawals),
            borderColor: 'rgb(255, 99, 132)',
            backgroundColor: 'rgba(255, 99, 132, 0.2)',
            tension: 0.1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return new Intl.NumberFormat('vi-VN').format(value) + ' VNĐ';
                    }
                }
            }
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.dataset.label + ': ' + 
                               new Intl.NumberFormat('vi-VN').format(context.parsed.y) + ' VNĐ';
                    }
                }
            }
        }
    }
});
</script>
@endpush
