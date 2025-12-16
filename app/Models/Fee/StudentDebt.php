<?php

namespace App\Models\Fee;

use Illuminate\Database\Eloquent\Model;
use App\Models\Fu\Term;
use App\Traits\LogsDebtActivity;
use Illuminate\Support\Facades\Log;

class StudentDebt extends Model
{
    use LogsDebtActivity;
    protected $table = 'student_debts';

    // Status constants
    public const STATUS_PENDING = 0;      // Chờ thanh toán
    public const STATUS_PAID = 1;         // Đã thanh toán đủ
    public const STATUS_CANCELLED = 3;    // Đã hủy

    // Removed STATUS_PARTIAL_PAID = 2 - không còn hỗ trợ thanh toán một phần

    protected $fillable = [
        'user_code',
        'user_login',
        'term_id',
        'term_name',
        'fee_type_id',
        'fee_type_code',
        'original_amount',
        'discount_amount',
        'discount_percentage',
        'discount_reason',
        'amount',
        'paid_amount',
        'status',
        'description',
        'created_by',
        'canceled_by',
        'canceled_at',
        'tuition_period_subject_id',
        'subject_id',
        'subject_code',
        'subject_name',
    ];

    public function term()
    {
        return $this->belongsTo(Term::class, 'term_id');
    }

    public function feeType()
    {
        return $this->belongsTo(FeeType::class, 'fee_type_id');
    }

    public function payments()
    {
        return $this->hasMany(DebtPayment::class, 'debt_id');
    }

    public function refunds()
    {
        return $this->hasMany(DebtRefund::class, 'debt_id');
    }

    public function fee()
    {
        return $this->belongsTo(Fee::class, 'fee_id');
    }

    /**
     * Lấy tên loại phí chi tiết
     */
    public function getTypeFeeNameAttribute()
    {
        $typeNames = [
            1 => 'Phí học kỳ',
            2 => 'Phí sách',
            3 => 'Tiếng anh cơ bản',
            4 => 'Tiếng anh nâng cao',
            5 => 'Bổ sung'
        ];

        return $typeNames[$this->type_fee] ?? 'Không xác định';
    }

    /**
     * Tính toán số tiền sau discount
     */
    public function calculateFinalAmount()
    {
        if ($this->discount_percentage > 0) {
            return $this->original_amount * (1 - $this->discount_percentage / 100);
        }

        return $this->original_amount - $this->discount_amount;
    }

    /**
     * Check if debt can be paid
     */
    public function canBePaid()
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Get remaining amount to be paid
     */
    public function getRemainingAmountAttribute()
    {
        return max(0, $this->amount - $this->paid_amount);
    }

    /**
     * Get status name
     */
    public function getStatusNameAttribute()
    {
        $statusNames = [
            self::STATUS_PENDING => 'Chờ thanh toán',
            self::STATUS_PAID => 'Đã thanh toán',
            self::STATUS_CANCELLED => 'Đã hủy'
        ];

        return $statusNames[$this->status] ?? 'Không xác định';
    }

    /**
     * Get status badge class for UI
     */
    public function getStatusBadgeClassAttribute()
    {
        $badgeClasses = [
            self::STATUS_PENDING => 'kt-badge--warning',
            self::STATUS_PAID => 'kt-badge--success',
            self::STATUS_CANCELLED => 'kt-badge--danger'
        ];

        return $badgeClasses[$this->status] ?? 'kt-badge--secondary';
    }

    /**
     * Kiểm tra có discount không
     */
    public function hasDiscount()
    {
        return $this->discount_amount > 0 || $this->discount_percentage > 0;
    }



    /**
     * Kiểm tra đã thanh toán đủ chưa
     */
    public function isFullyPaid()
    {
        return $this->paid_amount >= $this->amount;
    }

    /**
     * Lấy phần trăm đã thanh toán
     */
    public function getPaidPercentageAttribute()
    {
        if ($this->amount <= 0) {
            return 0;
        }

        return round(($this->paid_amount / $this->amount) * 100, 2);
    }

    /**
     * Lấy số tiền discount formatted
     */
    public function getFormattedDiscountAmountAttribute()
    {
        if (!$this->hasDiscount()) {
            return null;
        }

        return number_format($this->discount_amount, 0, ',', '.') . ' VNĐ';
    }

    /**
     * Lấy số tiền gốc formatted
     */
    public function getFormattedOriginalAmountAttribute()
    {
        return number_format($this->original_amount, 0, ',', '.') . ' VNĐ';
    }

    /**
     * Lấy số tiền cuối formatted
     */
    public function getFormattedAmountAttribute()
    {
        return number_format($this->amount, 0, ',', '.') . ' VNĐ';
    }

    /**
     * Lấy số tiền còn lại formatted
     */
    public function getFormattedRemainingAmountAttribute()
    {
        return number_format($this->remaining_amount, 0, ',', '.') . ' VNĐ';
    }

    /**
     * Kiểm tra trạng thái chờ thanh toán
     */
    public function isPending()
    {
        return $this->status == self::STATUS_PENDING;
    }

    /**
     * Kiểm tra trạng thái đã thanh toán đủ
     */
    public function isPaid()
    {
        return $this->status == self::STATUS_PAID;
    }



    /**
     * Kiểm tra trạng thái đã hủy
     */
    public function isCancelled()
    {
        return $this->status == self::STATUS_CANCELLED;
    }







    /**
     * Tự động cập nhật trạng thái dựa trên số tiền đã thanh toán
     * Chỉ cho phép thanh toán đủ - không còn hỗ trợ thanh toán một phần
     */
    public function updateStatusBasedOnPayment()
    {
        if ($this->paid_amount >= $this->amount) {
            $this->status = self::STATUS_PAID;
        } else {
            $this->status = self::STATUS_PENDING;
        }

        return $this;
    }

    /**
     * Log cancellation activity
     */
    public function logCancellation($reason)
    {
        Log::info('Debt cancelled', [
            'debt_id' => $this->id,
            'user_code' => $this->user_code,
            'amount' => $this->amount,
            'paid_amount' => $this->paid_amount,
            'reason' => $reason,
            'cancelled_by' => $this->canceled_by,
            'cancelled_at' => $this->canceled_at
        ]);
    }
}
