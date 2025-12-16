<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fee\StudentWallet;
use App\Models\Fee\WalletUnifiedTransactionView;
use App\Models\Fee\WalletActivityLog;
use App\Models\Fu\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class WalletDetailController extends Controller
{
    /**
     * Hiển thị chi tiết ví của sinh viên
     */
    public function show(Request $request, $userCode)
    {
        // Tìm sinh viên
        $user = User::where('user_code', $userCode)->first();
        if (!$user) {
            return redirect()->back()->with('error', 'Không tìm thấy sinh viên với mã: ' . $userCode);
        }
        
        // Tìm ví
        $wallet = StudentWallet::where('user_code', $userCode)->first();
        if (!$wallet) {
            return redirect()->back()->with('error', 'Sinh viên chưa có ví điện tử');
        }
        
        // Lấy thông số thời gian
        $startDate = $request->get('start_date', Carbon::now()->subMonths(3)->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        $limit = $request->get('limit', 50);
        
        // Lấy tất cả giao dịch từ view thống nhất
        $transactionsQuery = WalletUnifiedTransactionView::forUser($userCode);

        if ($startDate && $endDate) {
            $transactionsQuery->dateRange($startDate . ' 00:00:00', $endDate . ' 23:59:59');
        }

        $unifiedTransactions = $transactionsQuery
            ->orderBy('processed_at', 'desc')
            ->get();

        // Lấy activity logs (hoàn tiền)
        $activityLogsQuery = WalletActivityLog::where('user_code', $userCode);

        if ($startDate && $endDate) {
            $activityLogsQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        }

        $activityLogs = $activityLogsQuery
            ->orderBy('created_at', 'desc')
            ->get();

        // Merge và format tất cả giao dịch
        $allTransactions = collect();

        // Thêm unified transactions
        foreach ($unifiedTransactions as $transaction) {
            $allTransactions->push((object)[
                'id' => $transaction->id,
                'type' => $transaction->transaction_type,
                'type_name' => $this->getTransactionTypeName($transaction->transaction_type),
                'amount' => $transaction->amount,
                'balance_before' => $transaction->balance_before,
                'balance_after' => $transaction->balance_after,
                'description' => $transaction->description ?? $transaction->note ?? '',
                'processed_at' => $transaction->processed_at ? Carbon::parse($transaction->processed_at) : null,
                'source' => 'unified',
                'reference_type' => $transaction->source_type ?? null,
                'reference_id' => $transaction->source_id ?? null,
                'payment_method' => $transaction->payment_method ?? null
            ]);
        }

        // Thêm activity logs
        foreach ($activityLogs as $log) {
            $allTransactions->push((object)[
                'id' => 'activity_' . $log->id,
                'type' => $log->activity_type,
                'type_name' => $log->activity_type_name,
                'amount' => $log->amount,
                'balance_before' => $log->balance_before,
                'balance_after' => $log->balance_after,
                'description' => $log->description,
                'processed_at' => Carbon::parse($log->created_at),
                'source' => 'activity_log',
                'reference_type' => $log->reference_type,
                'reference_id' => $log->reference_id,
                'payment_method' => null,
                'metadata' => $log->metadata
            ]);
        }

        // Sắp xếp theo thời gian và phân trang
        $allTransactions = $allTransactions->sortByDesc('processed_at');

        // Manual pagination
        $currentPage = $request->get('page', 1);
        $perPage = $limit;
        $total = $allTransactions->count();
        $offset = ($currentPage - 1) * $perPage;

        $paginatedTransactions = $allTransactions->slice($offset, $perPage)->values();

        $transactions = new \Illuminate\Pagination\LengthAwarePaginator(
            $paginatedTransactions,
            $total,
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );
        
        // Thống kê tổng quan
        $statistics = WalletUnifiedTransactionView::getStatisticsForUser($userCode, $startDate, $endDate);
        
        // Thống kê theo tháng (6 tháng gần nhất)
        $monthlyStats = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthStart = $month->copy()->startOfMonth();
            $monthEnd = $month->copy()->endOfMonth();
            
            $monthTransactions = WalletUnifiedTransactionView::forUser($userCode)
                ->dateRange($monthStart, $monthEnd)
                ->get();
            
            $monthlyStats[] = [
                'month' => $month->format('m/Y'),
                'deposits' => $monthTransactions->where('transaction_type', 'deposit')->sum('amount'),
                'withdrawals' => $monthTransactions->whereIn('transaction_type', ['withdraw', 'payment', 'fee_payment'])->sum('amount'),
                'transaction_count' => $monthTransactions->count()
            ];
        }
        
        // Lấy activity logs
        $activityLogs = WalletActivityLog::where('user_code', $userCode)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();
        
        // Thống kê theo nguồn giao dịch
        $sourceStats = WalletUnifiedTransactionView::forUser($userCode)
            ->selectRaw('source_type, COUNT(*) as count, SUM(amount) as total_amount')
            ->groupBy('source_type')
            ->get();

        // Thống kê theo phương thức thanh toán
        $paymentMethodStats = WalletUnifiedTransactionView::forUser($userCode)
            ->selectRaw('payment_method, COUNT(*) as count, SUM(amount) as total_amount')
            ->whereNotNull('payment_method')
            ->groupBy('payment_method')
            ->get();
        
        return view('admin_v1.fee.wallet.detail', compact(
            'user',
            'wallet', 
            'transactions',
            'statistics',
            'monthlyStats',
            'activityLogs',
            'sourceStats',
            'paymentMethodStats',
            'startDate',
            'endDate',
            'limit'
        ));
    }
    
    /**
     * Export lịch sử giao dịch
     */
    public function export(Request $request, $userCode)
    {
        $user = User::where('user_code', $userCode)->first();
        if (!$user) {
            return redirect()->back()->with('error', 'Không tìm thấy sinh viên');
        }
        
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        
        $transactions = WalletUnifiedTransactionView::forUser($userCode);
        
        if ($startDate && $endDate) {
            $transactions->dateRange($startDate . ' 00:00:00', $endDate . ' 23:59:59');
        }
        
        $transactions = $transactions->orderBy('processed_at', 'desc')->get();
        
        $filename = "lich_su_giao_dich_{$userCode}_" . date('Y_m_d_H_i_s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];
        
        $callback = function() use ($transactions, $user) {
            $file = fopen('php://output', 'w');
            
            // BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Headers
            fputcsv($file, [
                'STT',
                'Thời gian',
                'Loại giao dịch',
                'Nguồn',
                'Số tiền',
                'Số dư sau GD',
                'Phương thức',
                'Mô tả',
                'Trạng thái',
                'Người tạo',
                'Bảng nguồn'
            ]);
            
            // Data
            foreach ($transactions as $index => $transaction) {
                fputcsv($file, [
                    $index + 1,
                    $transaction->processed_at ? $transaction->processed_at->format('d/m/Y H:i:s') : '',
                    $transaction->transaction_type_text,
                    $transaction->source_type_text,
                    $transaction->formatted_amount,
                    number_format($transaction->balance_after, 0, ',', '.') . ' VNĐ',
                    $transaction->payment_method ?? '',
                    $transaction->description ?? '',
                    $transaction->status_text,
                    $transaction->created_by ?? '',
                    $transaction->source_table_text
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * API endpoint để lấy dữ liệu chart
     */
    public function chartData(Request $request, $userCode)
    {
        $months = $request->get('months', 6);
        
        $monthlyData = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthStart = $month->copy()->startOfMonth();
            $monthEnd = $month->copy()->endOfMonth();
            
            $transactions = WalletUnifiedTransactionView::forUser($userCode)
                ->dateRange($monthStart, $monthEnd)
                ->get();
            
            $monthlyData[] = [
                'month' => $month->format('m/Y'),
                'deposits' => $transactions->where('transaction_type', 'deposit')->sum('amount'),
                'withdrawals' => $transactions->whereIn('transaction_type', ['withdraw', 'payment', 'fee_payment'])->sum('amount'),
                'balance' => $transactions->last()->balance_after ?? 0
            ];
        }
        
        return response()->json($monthlyData);
    }
    
    /**
     * Tìm kiếm giao dịch
     */
    public function search(Request $request, $userCode)
    {
        $query = $request->get('q');
        $type = $request->get('type');
        $source = $request->get('source');
        
        $transactions = WalletUnifiedTransactionView::forUser($userCode);
        
        if ($query) {
            $transactions->where(function($q) use ($query) {
                $q->where('description', 'like', "%{$query}%")
                  ->orWhere('transaction_id', 'like', "%{$query}%")
                  ->orWhere('reference_id', 'like', "%{$query}%")
                  ->orWhere('invoice_id', 'like', "%{$query}%");
            });
        }
        
        if ($type) {
            $transactions->where('transaction_type', $type);
        }
        
        if ($source) {
            $transactions->where('source_type', $source);
        }
        
        $results = $transactions
            ->orderBy('processed_at', 'desc')
            ->limit(20)
            ->get();
        
        return response()->json([
            'transactions' => $results,
            'count' => $results->count()
        ]);
    }

    /**
     * Lấy tên loại giao dịch
     */
    private function getTransactionTypeName($type)
    {
        $types = [
            'deposit' => 'Nạp tiền',
            'withdraw' => 'Rút tiền',
            'payment' => 'Thanh toán',
            'refund' => 'Hoàn tiền',
            'transfer' => 'Chuyển khoản',
            'adjustment' => 'Điều chỉnh'
        ];

        return $types[$type] ?? ucfirst($type);
    }
}
