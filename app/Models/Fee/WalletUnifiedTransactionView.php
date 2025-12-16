<?php

namespace App\Models\Fee;

use Illuminate\Database\Eloquent\Model;

class WalletUnifiedTransactionView extends Model
{
    protected $table = 'wallet_unified_transactions_view';
    
    // View không có timestamps
    public $timestamps = false;
    
    // View chỉ đọc
    protected $guarded = ['*'];
    
    protected $casts = [
        'amount' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'processed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
    
    // Transaction types
    const TYPE_DEPOSIT = 'deposit';
    const TYPE_WITHDRAW = 'withdraw';
    const TYPE_PAYMENT = 'payment';
    const TYPE_REFUND = 'refund';
    const TYPE_TRANSFER = 'transfer';
    const TYPE_FEE_PAYMENT = 'fee_payment';
    const TYPE_CREATE = 'create';
    const TYPE_OTHER = 'other';
    
    // Source types
    const SOURCE_WALLET_SYSTEM = 'wallet_system';
    const SOURCE_DEBT_PAYMENT = 'debt_payment';
    
    /**
     * Relationships
     */
    public function wallet()
    {
        return $this->belongsTo(StudentWallet::class, 'user_code', 'user_code');
    }
    
    public function user()
    {
        return $this->belongsTo(\App\Models\Fu\User::class, 'user_code', 'user_code');
    }
    
    /**
     * Scopes
     */
    public function scopeForUser($query, $userCode)
    {
        return $query->where('user_code', $userCode);
    }
    
    public function scopeDeposits($query)
    {
        return $query->whereIn('transaction_type', [self::TYPE_DEPOSIT, self::TYPE_REFUND]);
    }
    
    public function scopeWithdrawals($query)
    {
        return $query->whereIn('transaction_type', [self::TYPE_WITHDRAW, self::TYPE_PAYMENT, self::TYPE_FEE_PAYMENT]);
    }
    
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
    
    public function scopeBySource($query, $source)
    {
        return $query->where('source_type', $source);
    }
    
    public function scopeByPaymentMethod($query, $method)
    {
        return $query->where('payment_method', $method);
    }
    
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('processed_at', [$startDate, $endDate]);
    }
    
    public function scopeRecent($query, $limit = 10)
    {
        return $query->orderBy('processed_at', 'desc')->limit($limit);
    }
    
    /**
     * Accessors
     */
    public function getFormattedAmountAttribute()
    {
        $prefix = in_array($this->transaction_type, [self::TYPE_DEPOSIT, self::TYPE_REFUND]) ? '+' : '-';
        return $prefix . number_format($this->amount, 0, ',', '.') . ' VNĐ';
    }
    
    public function getFormattedBalanceAfterAttribute()
    {
        return number_format($this->balance_after, 0, ',', '.') . ' VNĐ';
    }
    
    public function getTransactionTypeTextAttribute()
    {
        $typeMap = [
            self::TYPE_DEPOSIT => 'Nạp tiền',
            self::TYPE_WITHDRAW => 'Rút tiền',
            self::TYPE_PAYMENT => 'Thanh toán',
            self::TYPE_REFUND => 'Hoàn tiền',
            self::TYPE_TRANSFER => 'Chuyển khoản',
            self::TYPE_FEE_PAYMENT => 'Thanh toán học phí',
            self::TYPE_CREATE => 'Tạo ví',
            self::TYPE_OTHER => 'Khác'
        ];
        
        return $typeMap[$this->transaction_type] ?? 'Không xác định';
    }
    
    public function getSourceTypeTextAttribute()
    {
        $sourceMap = [
            self::SOURCE_WALLET_SYSTEM => 'Hệ thống ví',
            self::SOURCE_DEBT_PAYMENT => 'Thanh toán công nợ'
        ];
        
        return $sourceMap[$this->source_type] ?? 'Khác';
    }
    
    public function getStatusTextAttribute()
    {
        $statusMap = [
            'pending' => 'Đang xử lý',
            'completed' => 'Hoàn thành',
            'failed' => 'Thất bại',
            'cancelled' => 'Đã hủy'
        ];
        
        return $statusMap[$this->status] ?? 'Không xác định';
    }
    
    public function getStatusColorAttribute()
    {
        $colorMap = [
            'pending' => 'warning',
            'completed' => 'success',
            'failed' => 'danger',
            'cancelled' => 'secondary'
        ];
        
        return $colorMap[$this->status] ?? 'secondary';
    }
    
    public function getTransactionTypeColorAttribute()
    {
        $colorMap = [
            self::TYPE_DEPOSIT => 'success',
            self::TYPE_REFUND => 'info',
            self::TYPE_WITHDRAW => 'warning',
            self::TYPE_PAYMENT => 'primary',
            self::TYPE_FEE_PAYMENT => 'primary',
            self::TYPE_TRANSFER => 'secondary',
            self::TYPE_CREATE => 'light',
            self::TYPE_OTHER => 'dark'
        ];
        
        return $colorMap[$this->transaction_type] ?? 'secondary';
    }
    
    public function getSourceTableTextAttribute()
    {
        $tableMap = [
            'wallet_transactions' => 'Giao dịch ví',
            'debt_payments' => 'Thanh toán công nợ'
        ];
        
        return $tableMap[$this->source_table] ?? 'Khác';
    }
    
    /**
     * Static methods for statistics
     */
    public static function getStatisticsForUser($userCode, $startDate = null, $endDate = null)
    {
        $query = self::forUser($userCode);
        
        if ($startDate && $endDate) {
            $query->dateRange($startDate, $endDate);
        }
        
        $transactions = $query->get();
        
        return [
            'total_transactions' => $transactions->count(),
            'total_deposits' => $transactions->where('transaction_type', self::TYPE_DEPOSIT)->sum('amount'),
            'total_withdrawals' => $transactions->whereIn('transaction_type', [self::TYPE_WITHDRAW, self::TYPE_PAYMENT])->sum('amount'),
            'deposit_count' => $transactions->where('transaction_type', self::TYPE_DEPOSIT)->count(),
            'withdrawal_count' => $transactions->whereIn('transaction_type', [self::TYPE_WITHDRAW, self::TYPE_PAYMENT])->count(),
            'by_source' => $transactions->groupBy('source_type')->map(fn($group) => [
                'count' => $group->count(),
                'total_amount' => $group->sum('amount')
            ]),
            'by_payment_method' => $transactions->groupBy('payment_method')->map(fn($group) => [
                'count' => $group->count(),
                'total_amount' => $group->sum('amount')
            ])
        ];
    }
    
    /**
     * Get recent transactions for user
     */
    public static function getRecentForUser($userCode, $limit = 10)
    {
        return self::forUser($userCode)
            ->orderBy('processed_at', 'desc')
            ->limit($limit)
            ->get();
    }
    
    /**
     * Get transactions by date range for user
     */
    public static function getByDateRangeForUser($userCode, $startDate, $endDate)
    {
        return self::forUser($userCode)
            ->dateRange($startDate, $endDate)
            ->orderBy('processed_at', 'desc')
            ->get();
    }
}
