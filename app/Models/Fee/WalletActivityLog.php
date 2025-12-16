<?php

namespace App\Models\Fee;

use Illuminate\Database\Eloquent\Model;

class WalletActivityLog extends Model
{
    protected $table = 'wallet_activity_logs';

    protected $fillable = [
        'user_code',
        'user_login',
        'activity_type',
        'amount',
        'balance_before',
        'balance_after',
        'reference_type',
        'reference_id',
        'description',
        'processed_by',
        'metadata'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Activity types
    const TYPE_DEPOSIT = 'deposit';
    const TYPE_WITHDRAW = 'withdraw';
    const TYPE_REFUND = 'refund';
    const TYPE_PAYMENT = 'payment';
    const TYPE_TRANSFER = 'transfer';
    const TYPE_ADJUSTMENT = 'adjustment';

    /**
     * Tạo log hoạt động ví
     */
    public static function createLog($userCode, $activityType, $amount, $balanceBefore, $balanceAfter, $description, $referenceType = null, $referenceId = null, $processedBy = null, $metadata = null)
    {
        // Tìm user_login thực tế từ user_code
        $user = \App\Models\User::where('user_code', $userCode)->first();
        $userLogin = $user ? $user->user_login : $userCode;

        return self::create([
            'user_code' => $userCode,
            'user_login' => $userLogin,
            'activity_type' => $activityType,
            'amount' => $amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $balanceAfter,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'description' => $description,
            'processed_by' => $processedBy ?? 'system',
            'metadata' => $metadata
        ]);
    }

    /**
     * Lấy tên loại hoạt động
     */
    public function getActivityTypeNameAttribute()
    {
        $types = [
            self::TYPE_DEPOSIT => 'Nạp tiền',
            self::TYPE_WITHDRAW => 'Rút tiền',
            self::TYPE_REFUND => 'Hoàn tiền',
            self::TYPE_PAYMENT => 'Thanh toán',
            self::TYPE_TRANSFER => 'Chuyển khoản',
            self::TYPE_ADJUSTMENT => 'Điều chỉnh'
        ];

        return $types[$this->activity_type] ?? $this->activity_type;
    }

    /**
     * Format amount cho hiển thị
     */
    public function getFormattedAmountAttribute()
    {
        return number_format($this->amount, 0, ',', '.') . ' VNĐ';
    }

    /**
     * Format balance before cho hiển thị
     */
    public function getFormattedBalanceBeforeAttribute()
    {
        return number_format($this->balance_before, 0, ',', '.') . ' VNĐ';
    }

    /**
     * Format balance after cho hiển thị
     */
    public function getFormattedBalanceAfterAttribute()
    {
        return number_format($this->balance_after, 0, ',', '.') . ' VNĐ';
    }

    /**
     * Lấy màu sắc cho loại hoạt động
     */
    public function getActivityTypeColorAttribute()
    {
        $colors = [
            self::TYPE_DEPOSIT => 'success',
            self::TYPE_WITHDRAW => 'danger',
            self::TYPE_REFUND => 'info',
            self::TYPE_PAYMENT => 'warning',
            self::TYPE_TRANSFER => 'primary',
            self::TYPE_ADJUSTMENT => 'secondary'
        ];

        return $colors[$this->activity_type] ?? 'secondary';
    }
}
