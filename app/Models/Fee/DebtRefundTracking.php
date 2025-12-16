<?php

namespace App\Models\Fee;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DebtRefundTracking extends Model
{
    use HasFactory;

    protected $table = 'debt_refund_tracking';

    protected $fillable = [
        'refund_id',
        'debt_id',
        'user_code',
        'user_login',
        'tracking_step',
        'step_status',
        'step_description',
        'step_data',
        'processed_by',
        'started_at',
        'completed_at',
        'duration_seconds',
        'error_message',
        'error_details',
        'retry_count',
        'last_retry_at',
        'notes',
        'metadata'
    ];

    protected $casts = [
        'step_data' => 'array',
        'metadata' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'last_retry_at' => 'datetime'
    ];

    // Step status constants
    public const STATUS_PENDING = 'pending';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_FAILED = 'failed';

    // Common tracking steps
    public const STEP_VALIDATION = 'validation';
    public const STEP_DEBT_CHECK = 'debt_check';
    public const STEP_WALLET_CHECK = 'wallet_check';
    public const STEP_REFUND_CALCULATION = 'refund_calculation';
    public const STEP_WALLET_REFUND = 'wallet_refund';
    public const STEP_DEBT_CANCELLATION = 'debt_cancellation';
    public const STEP_NOTIFICATION = 'notification';
    public const STEP_COMPLETION = 'completion';

    /**
     * Relationship với DebtRefund
     */
    public function refund()
    {
        return $this->belongsTo(DebtRefund::class, 'refund_id');
    }

    /**
     * Relationship với StudentDebt
     */
    public function debt()
    {
        return $this->belongsTo(StudentDebt::class, 'debt_id');
    }

    /**
     * Relationship với User
     */
    public function user()
    {
        return $this->belongsTo(\App\Models\Fu\User::class, 'user_code', 'user_code');
    }

    /**
     * Get step status label
     */
    public function getStatusLabelAttribute()
    {
        $labels = [
            self::STATUS_PENDING => 'Chờ xử lý',
            self::STATUS_PROCESSING => 'Đang xử lý',
            self::STATUS_COMPLETED => 'Đã hoàn thành',
            self::STATUS_FAILED => 'Thất bại'
        ];

        return $labels[$this->step_status] ?? 'Không xác định';
    }

    /**
     * Get step name label
     */
    public function getStepLabelAttribute()
    {
        $labels = [
            self::STEP_VALIDATION => 'Kiểm tra dữ liệu',
            self::STEP_DEBT_CHECK => 'Kiểm tra công nợ',
            self::STEP_WALLET_CHECK => 'Kiểm tra ví sinh viên',
            self::STEP_REFUND_CALCULATION => 'Tính toán số tiền hoàn',
            self::STEP_WALLET_REFUND => 'Hoàn tiền vào ví',
            self::STEP_DEBT_CANCELLATION => 'Hủy công nợ',
            self::STEP_NOTIFICATION => 'Gửi thông báo',
            self::STEP_COMPLETION => 'Hoàn tất quy trình'
        ];

        return $labels[$this->tracking_step] ?? $this->tracking_step;
    }

    /**
     * Mark step as started
     */
    public function markAsStarted($processedBy = 'system')
    {
        $this->update([
            'step_status' => self::STATUS_PROCESSING,
            'started_at' => now(),
            'processed_by' => $processedBy
        ]);
    }

    /**
     * Mark step as completed
     */
    public function markAsCompleted($notes = null, $stepData = null)
    {
        $completedAt = now();
        $duration = $this->started_at ? $completedAt->diffInSeconds($this->started_at) : null;

        $updateData = [
            'step_status' => self::STATUS_COMPLETED,
            'completed_at' => $completedAt,
            'duration_seconds' => $duration
        ];

        if ($notes) {
            $updateData['notes'] = $notes;
        }

        if ($stepData) {
            $updateData['step_data'] = array_merge($this->step_data ?? [], $stepData);
        }

        $this->update($updateData);
    }

    /**
     * Mark step as failed
     */
    public function markAsFailed($errorMessage, $errorDetails = null)
    {
        $completedAt = now();
        $duration = $this->started_at ? $completedAt->diffInSeconds($this->started_at) : null;

        $this->update([
            'step_status' => self::STATUS_FAILED,
            'completed_at' => $completedAt,
            'duration_seconds' => $duration,
            'error_message' => $errorMessage,
            'error_details' => $errorDetails,
            'retry_count' => $this->retry_count + 1,
            'last_retry_at' => now()
        ]);
    }

    /**
     * Scope for filtering by refund
     */
    public function scopeByRefund($query, $refundId)
    {
        return $query->where('refund_id', $refundId);
    }

    /**
     * Scope for filtering by status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('step_status', $status);
    }

    /**
     * Scope for filtering by step
     */
    public function scopeByStep($query, $step)
    {
        return $query->where('tracking_step', $step);
    }

    /**
     * Scope for filtering by user
     */
    public function scopeByUser($query, $userCode)
    {
        return $query->where('user_code', $userCode);
    }

    /**
     * Get formatted duration
     */
    public function getFormattedDurationAttribute()
    {
        if (!$this->duration_seconds) {
            return 'N/A';
        }

        if ($this->duration_seconds < 60) {
            return $this->duration_seconds . ' giây';
        }

        $minutes = floor($this->duration_seconds / 60);
        $seconds = $this->duration_seconds % 60;

        return $minutes . ' phút ' . $seconds . ' giây';
    }
}
