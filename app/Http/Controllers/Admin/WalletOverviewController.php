<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fee\StudentWallet;
use App\Models\Fee\WalletUnifiedTransactionView;
use App\Models\Fee\WalletActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class WalletOverviewController extends Controller
{
    /**
     * Trang tổng quan hệ thống ví
     */
    public function index(Request $request)
    {
        // Thống kê tổng quan
        $totalWallets = StudentWallet::count();
        $activeWallets = StudentWallet::where('is_locked', false)->count();
        $lockedWallets = StudentWallet::where('is_locked', true)->count();
        $totalBalance = StudentWallet::sum('balance');
        
        // Thống kê giao dịch
        $totalTransactions = WalletUnifiedTransactionView::count();
        $todayTransactions = WalletUnifiedTransactionView::whereDate('processed_at', today())->count();
        $monthTransactions = WalletUnifiedTransactionView::whereMonth('processed_at', now()->month)->count();

        // Thống kê theo loại giao dịch
        $transactionStats = WalletUnifiedTransactionView::selectRaw('
            transaction_type,
            COUNT(*) as count,
            SUM(amount) as total_amount
        ')
        ->groupBy('transaction_type')
        ->get();

        // Thống kê theo nguồn
        $sourceStats = WalletUnifiedTransactionView::selectRaw('
            source_type,
            COUNT(*) as count,
            SUM(amount) as total_amount
        ')
        ->groupBy('source_type')
        ->get();
        
        // Top 10 ví có số dư cao nhất
        $topWallets = StudentWallet::with('user')
            ->orderBy('balance', 'desc')
            ->limit(10)
            ->get();
        
        // Giao dịch gần đây
        $recentTransactions = WalletUnifiedTransactionView::with('user')
            ->orderBy('processed_at', 'desc')
            ->limit(20)
            ->get();
        
        // Thống kê theo tháng (12 tháng gần nhất)
        $monthlyStats = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthStart = $month->copy()->startOfMonth();
            $monthEnd = $month->copy()->endOfMonth();
            
            $monthData = WalletUnifiedTransactionView::selectRaw('
                COUNT(*) as transaction_count,
                SUM(CASE WHEN transaction_type IN ("deposit", "refund") THEN amount ELSE 0 END) as deposits,
                SUM(CASE WHEN transaction_type IN ("withdraw", "payment", "fee_payment") THEN amount ELSE 0 END) as withdrawals
            ')
            ->whereBetween('processed_at', [$monthStart, $monthEnd])
            ->first();
            
            $monthlyStats[] = [
                'month' => $month->format('m/Y'),
                'transaction_count' => $monthData->transaction_count ?? 0,
                'deposits' => $monthData->deposits ?? 0,
                'withdrawals' => $monthData->withdrawals ?? 0
            ];
        }
        
        // Thống kê hoạt động gần đây
        $recentActivities = WalletActivityLog::with('wallet')
            ->orderBy('created_at', 'desc')
            ->limit(15)
            ->get();
        
        // Cảnh báo và vấn đề
        $alerts = $this->getSystemAlerts();
        
        return view('admin_v1.fee.wallet.overview', compact(
            'totalWallets',
            'activeWallets', 
            'lockedWallets',
            'totalBalance',
            'totalTransactions',
            'todayTransactions',
            'monthTransactions',
            'transactionStats',
            'sourceStats',
            'topWallets',
            'recentTransactions',
            'monthlyStats',
            'recentActivities',
            'alerts'
        ));
    }
    
    /**
     * API endpoint cho dashboard data
     */
    public function dashboardData(Request $request)
    {
        $period = $request->get('period', '7d'); // 7d, 30d, 90d
        
        switch($period) {
            case '7d':
                $startDate = Carbon::now()->subDays(7);
                break;
            case '30d':
                $startDate = Carbon::now()->subDays(30);
                break;
            case '90d':
                $startDate = Carbon::now()->subDays(90);
                break;
            default:
                $startDate = Carbon::now()->subDays(7);
                break;
        }
        
        // Thống kê theo ngày
        $dailyStats = WalletUnifiedTransactionView::selectRaw('
            DATE(processed_at) as date,
            COUNT(*) as transaction_count,
            SUM(CASE WHEN transaction_type IN ("deposit", "refund") THEN amount ELSE 0 END) as deposits,
            SUM(CASE WHEN transaction_type IN ("withdraw", "payment", "fee_payment") THEN amount ELSE 0 END) as withdrawals
        ')
        ->where('processed_at', '>=', $startDate)
        ->groupBy(DB::raw('DATE(processed_at)'))
        ->orderBy('date')
        ->get();
        
        return response()->json([
            'daily_stats' => $dailyStats,
            'period' => $period,
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => now()->format('Y-m-d')
        ]);
    }
    
    /**
     * Thống kê chi tiết theo bảng nguồn
     */
    public function sourceAnalysis(Request $request)
    {
        $analysis = WalletUnifiedTransactionView::selectRaw('
            source_table,
            source_type,
            COUNT(*) as transaction_count,
            COUNT(DISTINCT user_code) as unique_users,
            SUM(amount) as total_amount,
            AVG(amount) as avg_amount,
            MIN(amount) as min_amount,
            MAX(amount) as max_amount,
            MIN(processed_at) as first_transaction,
            MAX(processed_at) as last_transaction
        ')
        ->groupBy('source_table', 'source_type')
        ->orderBy('transaction_count', 'desc')
        ->get();
        
        return response()->json($analysis);
    }
    
    /**
     * Tìm kiếm ví và giao dịch
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        $type = $request->get('type', 'all'); // wallet, transaction, user
        
        $results = [];
        
        if ($type === 'all' || $type === 'wallet') {
            $wallets = StudentWallet::with('user')
                ->where(function($q) use ($query) {
                    $q->where('user_code', 'like', "%{$query}%")
                      ->orWhere('user_login', 'like', "%{$query}%")
                      ->orWhereHas('user', function($userQuery) use ($query) {
                          $userQuery->where('user_surname', 'like', "%{$query}%")
                                   ->orWhere('user_givenname', 'like', "%{$query}%")
                                   ->orWhere('user_email', 'like', "%{$query}%");
                      });
                })
                ->limit(10)
                ->get();
            
            $results['wallets'] = $wallets;
        }
        
        if ($type === 'all' || $type === 'transaction') {
            $transactions = WalletUnifiedTransactionView::where(function($q) use ($query) {
                $q->where('user_code', 'like', "%{$query}%")
                  ->orWhere('transaction_id', 'like', "%{$query}%")
                  ->orWhere('reference_id', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->orderBy('processed_at', 'desc')
            ->limit(15)
            ->get();
            
            $results['transactions'] = $transactions;
        }
        
        return response()->json($results);
    }
    
    /**
     * Export báo cáo tổng quan
     */
    public function exportReport(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->subMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        
        // Lấy dữ liệu báo cáo
        $reportData = $this->generateReportData($startDate, $endDate);
        
        $filename = "bao_cao_vi_" . date('Y_m_d_H_i_s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];
        
        $callback = function() use ($reportData) {
            $file = fopen('php://output', 'w');
            
            // BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Headers
            fputcsv($file, [
                'Mã sinh viên',
                'Tên sinh viên',
                'Số dư hiện tại',
                'Tổng nạp',
                'Tổng chi',
                'Số giao dịch',
                'Giao dịch cuối',
                'Trạng thái ví'
            ]);
            
            // Data
            foreach ($reportData as $row) {
                fputcsv($file, [
                    $row['user_code'],
                    $row['user_name'],
                    number_format($row['balance'], 0, ',', '.') . ' VNĐ',
                    number_format($row['total_deposits'], 0, ',', '.') . ' VNĐ',
                    number_format($row['total_withdrawals'], 0, ',', '.') . ' VNĐ',
                    $row['transaction_count'],
                    $row['last_transaction'] ? Carbon::parse($row['last_transaction'])->format('d/m/Y H:i') : '',
                    $row['is_locked'] ? 'Đã khóa' : 'Hoạt động'
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Tạo dữ liệu báo cáo
     */
    protected function generateReportData($startDate, $endDate)
    {
        return StudentWallet::with('user')
            ->leftJoin('unified_wallet_transactions_view as uwt', 'student_wallets.user_code', '=', 'uwt.user_code')
            ->selectRaw('
                student_wallets.user_code,
                student_wallets.balance,
                student_wallets.is_locked,
                COUNT(uwt.id) as transaction_count,
                SUM(CASE WHEN uwt.transaction_type IN ("deposit", "refund") THEN uwt.amount ELSE 0 END) as total_deposits,
                SUM(CASE WHEN uwt.transaction_type IN ("withdraw", "payment", "fee_payment") THEN uwt.amount ELSE 0 END) as total_withdrawals,
                MAX(uwt.processed_at) as last_transaction
            ')
            ->whereBetween('uwt.processed_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->groupBy('student_wallets.id', 'student_wallets.user_code', 'student_wallets.balance', 'student_wallets.is_locked')
            ->get()
            ->map(function($wallet) {
                return [
                    'user_code' => $wallet->user_code,
                    'user_name' => $wallet->user ? 
                        $wallet->user->user_surname . ' ' . $wallet->user->user_middlename . ' ' . $wallet->user->user_givenname : 
                        'N/A',
                    'balance' => $wallet->balance,
                    'total_deposits' => $wallet->total_deposits,
                    'total_withdrawals' => $wallet->total_withdrawals,
                    'transaction_count' => $wallet->transaction_count,
                    'last_transaction' => $wallet->last_transaction,
                    'is_locked' => $wallet->is_locked
                ];
            })
            ->toArray();
    }
    
    /**
     * Lấy các cảnh báo hệ thống
     */
    protected function getSystemAlerts()
    {
        $alerts = [];
        
        // Ví có số dư âm
        $negativeBalances = StudentWallet::where('balance', '<', 0)->count();
        if ($negativeBalances > 0) {
            $alerts[] = [
                'type' => 'warning',
                'message' => "Có {$negativeBalances} ví có số dư âm",
                'action' => 'Kiểm tra và xử lý'
            ];
        }
        
        // Giao dịch bất thường (số tiền quá lớn)
        $largeTransactions = WalletUnifiedTransactionView::where('amount', '>', 15000000)
            ->whereDate('processed_at', today())
            ->count();
        if ($largeTransactions > 0) {
            $alerts[] = [
                'type' => 'info',
                'message' => "Có {$largeTransactions} giao dịch lớn hôm nay (>15M VNĐ)",
                'action' => 'Xem chi tiết'
            ];
        }
        
        // Ví bị khóa nhiều
        $lockedWallets = StudentWallet::where('is_locked', true)->count();
        if ($lockedWallets > 10) {
            $alerts[] = [
                'type' => 'warning',
                'message' => "Có {$lockedWallets} ví đang bị khóa",
                'action' => 'Xem danh sách'
            ];
        }
        
        return $alerts;
    }
}
