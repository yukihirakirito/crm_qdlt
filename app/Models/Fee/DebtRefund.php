<?php

namespace App\Models\Fee;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DebtRefund extends Model
{
    use HasFactory;

    protected $table = 'debt_refunds';

    protected $fillable = [
        'debt_id',
        'user_code',
        'user_login',
        'refund_amount',
        'original_paid_amount',
        'refund_reason',
        'refund_status',
        'refund_method',
        'transaction_reference',
        'wallet_transaction_id',
        'processed_by',
        'processed_at',
        'notes',
        'metadata',
        'error_message',
        'retry_count',
        'last_retry_at',
        'completed_at',
        'admin_note'
    ];

    protected $casts = [
        'refund_amount' => 'decimal:2',
        'original_paid_amount' => 'decimal:2',
        'processed_at' => 'datetime',
        'last_retry_at' => 'datetime',
        'completed_at' => 'datetime',
        'metadata' => 'array'
    ];

    public const STATUS_PENDING = 'pending';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_FAILED = 'failed';

    public const METHOD_WALLET = 'wallet';
    public const METHOD_BANK_TRANSFER = 'bank_transfer';
    public const METHOD_CASH = 'cash';

    /**
     * Relationship với StudentDebt
     */
    public function debt()
    {
        return $this->belongsTo(StudentDebt::class, 'debt_id');
    }

    /**
     * Relationship với WalletTransaction
     */
    public function walletTransaction()
    {
        return $this->belongsTo(WalletTransaction::class, 'wallet_transaction_id');
    }

    /**
     * Relationship với User
     */
    public function user()
    {
        return $this->belongsTo(\App\Models\Fu\User::class, 'user_code', 'user_code');
    }

    /**
     * Get refund status label
     */
    public function getStatusLabelAttribute()
    {
        $labels = [
            self::STATUS_PENDING => 'Đang xử lý',
            self::STATUS_COMPLETED => 'Đã hoàn thành',
            self::STATUS_FAILED => 'Thất bại'
        ];

        return $labels[$this->refund_status] ?? 'Không xác định';
    }

    /**
     * Get refund method label
     */
    public function getMethodLabelAttribute()
    {
        $labels = [
            self::METHOD_WALLET => 'Ví sinh viên',
            self::METHOD_BANK_TRANSFER => 'Chuyển khoản ngân hàng',
            self::METHOD_CASH => 'Tiền mặt'
        ];

        return $labels[$this->refund_method] ?? 'Không xác định';
    }

    /**
     * Get processed by user display name
     */
    public function getProcessedByDisplayAttribute()
    {
        return $this->processed_by ?: 'system';
    }



    /**
     * Scope for filtering by status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('refund_status', $status);
    }

    /**
     * Scope for filtering by user
     */
    public function scopeByUser($query, $userCode)
    {
        return $query->where('user_code', $userCode);
    }

    /**
     * Scope for filtering by date range
     */
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('processed_at', [$startDate, $endDate]);
    }

    /**
     * Mark refund as failed with error message
     */
    public function markAsFailed($errorMessage, $adminNote = null)
    {
        $this->update([
            'refund_status' => self::STATUS_FAILED,
            'error_message' => $errorMessage,
            'admin_note' => $adminNote,
            'completed_at' => now()
        ]);
    }

    /**
     * Mark refund as completed
     */
    public function markAsCompleted($adminNote = null)
    {
        $this->update([
            'refund_status' => self::STATUS_COMPLETED,
            'completed_at' => now(),
            'admin_note' => $adminNote
        ]);
    }

    /**
     * Increment retry count
     */
    public function incrementRetry($errorMessage = null)
    {
        $this->update([
            'retry_count' => $this->retry_count + 1,
            'last_retry_at' => now(),
            'error_message' => $errorMessage
        ]);
    }


}
