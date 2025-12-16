@extends('layouts.admin_v1.main')

@section('title', 'Tổng quan hệ thống ví')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">Tổng quan hệ thống ví</h1>
                    <p class="text-muted">Dashboard quản lý và thống kê toàn bộ hệ thống ví sinh viên</p>
                </div>
                <div>
                    <a href="{{ route('admin.wallet.overview.export') }}" class="btn btn-success">
                        <i class="fas fa-download"></i> Export Báo cáo
                    </a>
                    <a href="{{ route('admin.wallet.list') }}" class="btn btn-primary">
                        <i class="fas fa-list"></i> Danh sách ví
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Cảnh báo hệ thống -->
    @if(count($alerts) > 0)
    <div class="row mb-4">
        <div class="col-12">
            <div class="alert alert-warning">
                <h5><i class="fas fa-exclamation-triangle"></i> Cảnh báo hệ thống</h5>
                <ul class="mb-0">
                    @foreach($alerts as $alert)
                    <li class="text-{{ $alert['type'] }}">{{ $alert['message'] }} - {{ $alert['action'] }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    <!-- Thống kê tổng quan -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h3 class="mb-0">{{ number_format($totalWallets) }}</h3>
                            <small>Tổng số ví</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-wallet fa-2x"></i>
                        </div>
                    </div>
                    <div class="mt-2">
                        <small>
                            <i class="fas fa-unlock text-success"></i> {{ $activeWallets }} hoạt động
                            <i class="fas fa-lock text-danger ml-2"></i> {{ $lockedWallets }} bị khóa
                        </small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h3 class="mb-0">{{ number_format($totalBalance, 0, ',', '.') }}</h3>
                            <small>Tổng số dư (VNĐ)</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-coins fa-2x"></i>
                        </div>
                    </div>
                    <div class="mt-2">
                        <small>Trung bình: {{ number_format($totalBalance / max($totalWallets, 1), 0, ',', '.') }} VNĐ/ví</small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h3 class="mb-0">{{ number_format($totalTransactions) }}</h3>
                            <small>Tổng giao dịch</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-exchange-alt fa-2x"></i>
                        </div>
                    </div>
                    <div class="mt-2">
                        <small>
                            Hôm nay: {{ $todayTransactions }} | Tháng này: {{ $monthTransactions }}
                        </small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h3 class="mb-0">{{ count($topWallets) }}</h3>
                            <small>Top ví hoạt động</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-trophy fa-2x"></i>
                        </div>
                    </div>
                    <div class="mt-2">
                        <small>Ví cao nhất: {{ $topWallets->first() ? number_format($topWallets->first()->balance, 0, ',', '.') . ' VNĐ' : '0 VNĐ' }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Biểu đồ và thống kê -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-line"></i> Biểu đồ giao dịch 12 tháng gần nhất
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="monthlyChart" height="100"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-pie"></i> Phân bố theo loại giao dịch
                    </h5>
                </div>
                <div class="card-body">
                    @foreach($transactionStats as $stat)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>{{ ucfirst($stat->transaction_type) }}</span>
                            <span class="font-weight-bold">{{ $stat->count }}</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-primary"
                                 style="width: {{ $totalTransactions > 0 ? ($stat->count / $totalTransactions) * 100 : 0 }}%"></div>
                        </div>
                        <small class="text-muted">{{ number_format($stat->total_amount, 0, ',', '.') }} VNĐ</small>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Thống kê theo nguồn và Top wallets -->
    <div class="row mb-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-source-fork"></i> Thống kê theo nguồn giao dịch
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Nguồn</th>
                                    <th>Số GD</th>
                                    <th>Tổng tiền</th>
                                    <th>%</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sourceStats as $stat)
                                <tr>
                                    <td>{{ ucfirst(str_replace('_', ' ', $stat->source_type)) }}</td>
                                    <td>{{ $stat->count }}</td>
                                    <td>{{ number_format($stat->total_amount, 0, ',', '.') }} VNĐ</td>
                                    <td>
                                        <span class="badge badge-primary">
                                            {{ $totalTransactions > 0 ? round(($stat->count / $totalTransactions) * 100, 1) : 0 }}%
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-trophy"></i> Top 10 ví có số dư cao nhất
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Mã SV</th>
                                    <th>Tên</th>
                                    <th>Số dư</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topWallets as $index => $wallet)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <a href="{{ route('admin.wallet.detail', $wallet->user_code) }}" 
                                           class="text-primary font-weight-bold">
                                            {{ $wallet->user_code }}
                                        </a>
                                    </td>
                                    <td>
                                        @if($wallet->user)
                                            {{ $wallet->user->user_surname }} {{ $wallet->user->user_givenname }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>
                                        <span class="text-success font-weight-bold">
                                            {{ number_format($wallet->balance, 0, ',', '.') }} VNĐ
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Giao dịch gần đây -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-history"></i> Giao dịch gần đây
                        <span class="badge badge-info">{{ count($recentTransactions) }} giao dịch</span>
                    </h5>
                </div>
                <div class="card-body">
                    @if(count($recentTransactions) > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Thời gian</th>
                                    <th>Mã SV</th>
                                    <th>Loại GD</th>
                                    <th>Nguồn</th>
                                    <th>Số tiền</th>
                                    <th>Mô tả</th>
                                    <th>Trạng thái</th>
                                    <th>Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentTransactions as $transaction)
                                <tr>
                                    <td>
                                        {{ $transaction->processed_at ? $transaction->processed_at->format('d/m/Y H:i') : '' }}
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.wallet.detail', $transaction->user_code) }}" 
                                           class="text-primary font-weight-bold">
                                            {{ $transaction->user_code }}
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $transaction->transaction_type_color }}">
                                            {{ $transaction->transaction_type_text }}
                                        </span>
                                    </td>
                                    <td>
                                        <small>{{ $transaction->source_type_text }}</small>
                                    </td>
                                    <td>
                                        <span class="font-weight-bold {{ in_array($transaction->transaction_type, ['deposit', 'refund']) ? 'text-success' : 'text-danger' }}">
                                            {{ $transaction->formatted_amount }}
                                        </span>
                                    </td>
                                    <td>
                                        <span title="{{ $transaction->description }}">
                                            {{ Str::limit($transaction->description, 40) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $transaction->status_color }}">
                                            {{ $transaction->status_text }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.wallet.detail', $transaction->user_code) }}" 
                                           class="btn btn-sm btn-outline-primary" title="Xem chi tiết">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Chưa có giao dịch nào</p>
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
// Biểu đồ giao dịch theo tháng
const ctx = document.getElementById('monthlyChart').getContext('2d');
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
            tension: 0.1,
            fill: false
        }, {
            label: 'Chi tiêu',
            data: monthlyData.map(item => item.withdrawals),
            borderColor: 'rgb(255, 99, 132)',
            backgroundColor: 'rgba(255, 99, 132, 0.2)',
            tension: 0.1,
            fill: false
        }, {
            label: 'Số giao dịch',
            data: monthlyData.map(item => item.transaction_count),
            borderColor: 'rgb(54, 162, 235)',
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            tension: 0.1,
            yAxisID: 'y1',
            fill: false
        }]
    },
    options: {
        responsive: true,
        interaction: {
            mode: 'index',
            intersect: false,
        },
        scales: {
            x: {
                display: true,
                title: {
                    display: true,
                    text: 'Tháng'
                }
            },
            y: {
                type: 'linear',
                display: true,
                position: 'left',
                title: {
                    display: true,
                    text: 'Số tiền (VNĐ)'
                },
                ticks: {
                    callback: function(value) {
                        return new Intl.NumberFormat('vi-VN').format(value) + ' VNĐ';
                    }
                }
            },
            y1: {
                type: 'linear',
                display: true,
                position: 'right',
                title: {
                    display: true,
                    text: 'Số giao dịch'
                },
                grid: {
                    drawOnChartArea: false,
                },
            },
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: function(context) {
                        let label = context.dataset.label || '';
                        if (label) {
                            label += ': ';
                        }
                        if (context.datasetIndex === 2) {
                            label += context.parsed.y + ' giao dịch';
                        } else {
                            label += new Intl.NumberFormat('vi-VN').format(context.parsed.y) + ' VNĐ';
                        }
                        return label;
                    }
                }
            }
        }
    }
});

// Auto refresh data every 5 minutes
setInterval(function() {
    location.reload();
}, 300000);
</script>
@endpush
