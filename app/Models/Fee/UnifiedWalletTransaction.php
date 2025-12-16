<?php

namespace App\Models\Fee;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class UnifiedWalletTransaction extends Model
{
    protected $table = 'unified_wallet_transactions';
    
    protected $fillable = [
        'user_code',
        'user_login',
        'transaction_type',
        'source_type',
        'amount',
        'balance_before',
        'balance_after',
        'payment_method',
        'payment_channel',
        'transaction_id',
        'reference_id',
        'related_type',
        'related_id',
        'invoice_id',
        'term_name',
        'term_id',
        'description',
        'notes',
        'status',
        'processed_at',
        'created_by',
        'ip_address',
        'user_agent',
        'metadata'
    ];
    
    protected $casts = [
        'amount' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'processed_at' => 'datetime',
        'metadata' => 'array'
    ];
    
    // Transaction types
    const TYPE_DEPOSIT = 'deposit';
    const TYPE_WITHDRAW = 'withdraw';
    const TYPE_PAYMENT = 'payment';
    const TYPE_REFUND = 'refund';
    const TYPE_TRANSFER = 'transfer';
    const TYPE_FEE_PAYMENT = 'fee_payment';
    
    // Source types
    const SOURCE_MANUAL = 'manual';
    const SOURCE_BANKING = 'banking';
    const SOURCE_WALLET = 'wallet';
    const SOURCE_DNG = 'dng_payment';
    const SOURCE_SYSTEM = 'system';
    
    // Payment methods
    const METHOD_CASH = 'cash';
    const METHOD_BANKING = 'banking';
    const METHOD_WALLET = 'wallet';
    const METHOD_DNG = 'dng';
    
    // Status
    const STATUS_PENDING = 'pending';
    const STATUS_COMPLETED = 'completed';
    const STATUS_FAILED = 'failed';
    const STATUS_CANCELLED = 'cancelled';
    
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
        return $query->where('status', self::STATUS_COMPLETED);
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
        return $query->whereBetween('created_at', [$startDate, $endDate]);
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
            self::TYPE_FEE_PAYMENT => 'Thanh toán học phí'
        ];
        
        return $typeMap[$this->transaction_type] ?? 'Khác';
    }
    
    public function getSourceTypeTextAttribute()
    {
        $sourceMap = [
            self::SOURCE_MANUAL => 'Thủ công',
            self::SOURCE_BANKING => 'Ngân hàng',
            self::SOURCE_WALLET => 'Ví điện tử',
            self::SOURCE_DNG => 'Cổng DNG',
            self::SOURCE_SYSTEM => 'Hệ thống'
        ];
        
        return $sourceMap[$this->source_type] ?? 'Khác';
    }
    
    public function getStatusTextAttribute()
    {
        $statusMap = [
            self::STATUS_PENDING => 'Đang xử lý',
            self::STATUS_COMPLETED => 'Hoàn thành',
            self::STATUS_FAILED => 'Thất bại',
            self::STATUS_CANCELLED => 'Đã hủy'
        ];
        
        return $statusMap[$this->status] ?? 'Không xác định';
    }
    
    public function getStatusColorAttribute()
    {
        $colorMap = [
            self::STATUS_PENDING => 'warning',
            self::STATUS_COMPLETED => 'success',
            self::STATUS_FAILED => 'danger',
            self::STATUS_CANCELLED => 'secondary'
        ];
        
        return $colorMap[$this->status] ?? 'secondary';
    }
    
    /**
     * Static methods for creating transactions
     */
    public static function createDeposit($userCode, $userLogin, $amount, $balanceBefore, $balanceAfter, $options = [])
    {
        return self::create(array_merge([
            'user_code' => $userCode,
            'user_login' => $userLogin,
            'transaction_type' => self::TYPE_DEPOSIT,
            'source_type' => $options['source_type'] ?? self::SOURCE_MANUAL,
            'amount' => $amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $balanceAfter,
            'payment_method' => $options['payment_method'] ?? self::METHOD_CASH,
            'description' => $options['description'] ?? 'Nạp tiền vào ví',
            'status' => self::STATUS_COMPLETED,
            'processed_at' => now(),
            'created_by' => Auth::user()->user_login ?? 'system',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ], $options));
    }
    
    public static function createPayment($userCode, $userLogin, $amount, $balanceBefore, $balanceAfter, $options = [])
    {
        return self::create(array_merge([
            'user_code' => $userCode,
            'user_login' => $userLogin,
            'transaction_type' => self::TYPE_PAYMENT,
            'source_type' => self::SOURCE_WALLET,
            'amount' => $amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $balanceAfter,
            'payment_method' => self::METHOD_WALLET,
            'description' => $options['description'] ?? 'Thanh toán từ ví',
            'status' => self::STATUS_COMPLETED,
            'processed_at' => now(),
            'created_by' => Auth::user()->user_login ?? 'system',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ], $options));
    }
    
    public static function createBankingDeposit($userCode, $userLogin, $amount, $balanceBefore, $balanceAfter, $options = [])
    {
        return self::create(array_merge([
            'user_code' => $userCode,
            'user_login' => $userLogin,
            'transaction_type' => self::TYPE_DEPOSIT,
            'source_type' => self::SOURCE_BANKING,
            'amount' => $amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $balanceAfter,
            'payment_method' => self::METHOD_BANKING,
            'description' => $options['description'] ?? 'Nạp tiền qua ngân hàng',
            'status' => self::STATUS_COMPLETED,
            'processed_at' => now(),
            'created_by' => 'system',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ], $options));
    }
}
