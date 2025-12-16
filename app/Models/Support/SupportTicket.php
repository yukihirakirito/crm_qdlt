<?php

namespace App\Models\Support;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_code',
        'user_code',
        'user_name',
        'subject',
        'category',
        'priority',
        'status',
        'message',
        'advisor_login',
        'assigned_to',
        'last_reply_at',
        'last_reply_by',
        'read_by_student_at',
        'read_by_staff_at',
        'resolved_at',
        'closed_at',
        'rating',
        'rating_comment',
    ];

    protected $casts = [
        'last_reply_at' => 'datetime',
        'read_by_student_at' => 'datetime',
        'read_by_staff_at' => 'datetime',
        'resolved_at' => 'datetime',
        'closed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Status constants
    const STATUS_OPEN = 'open';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_WAITING_STUDENT = 'waiting_student';
    const STATUS_WAITING_STAFF = 'waiting_staff';
    const STATUS_RESOLVED = 'resolved';
    const STATUS_CLOSED = 'closed';

    // Priority constants
    const PRIORITY_LOW = 'low';
    const PRIORITY_MEDIUM = 'medium';
    const PRIORITY_HIGH = 'high';
    const PRIORITY_URGENT = 'urgent';

    // Category constants
    const CATEGORY_ACADEMIC = 'academic';
    const CATEGORY_FINANCIAL = 'financial';
    const CATEGORY_TECHNICAL = 'technical';
    const CATEGORY_GENERAL = 'general';

    /**
     * Get the user that owns the ticket
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_code', 'user_code');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'advisor_login', 'user_login');
    }
    /**
     * Get all replies for this ticket
     */
    public function replies()
    {
        return $this->hasMany(SupportReply::class, 'ticket_id');
    }

    // Kiểm tra xem staff đã đọc phản hồi mới nhất chưa
    public function getHasUnreadRepliesForStaffAttribute()
    {
        if (!$this->last_reply_at) {
            if (!$this->read_by_staff_at) {
                return true;
            }
            return false;
        }
        return !$this->read_by_staff_at || $this->last_reply_at->gt($this->read_by_staff_at);
    }

    /**
     * Get the latest reply
     */
    public function latestReply()
    {
        return $this->hasOne(SupportReply::class, 'ticket_id')->latest();
    }

    /**
     * Get status display name
     */
    public function getStatusDisplayAttribute()
    {
        $statuses = [
            self::STATUS_OPEN => 'Mở',
            self::STATUS_IN_PROGRESS => 'Đang xử lý',
            self::STATUS_WAITING_STUDENT => 'Chờ sinh viên',
            self::STATUS_WAITING_STAFF => 'Chờ cán bộ',
            self::STATUS_RESOLVED => 'Đã giải quyết',
            self::STATUS_CLOSED => 'Đã đóng'
        ];

        return $statuses[$this->status] ?? $this->status;
    }

    /**
     * Get priority display name
     */
    public function getPriorityDisplayAttribute()
    {
        $priorities = [
            self::PRIORITY_LOW => 'Thấp',
            self::PRIORITY_MEDIUM => 'Trung bình',
            self::PRIORITY_HIGH => 'Cao',
            self::PRIORITY_URGENT => 'Khẩn cấp'
        ];

        return $priorities[$this->priority] ?? $this->priority;
    }

    /**
     * Get category display name
     */
    public function getCategoryDisplayAttribute()
    {
        $categories = [
            self::CATEGORY_ACADEMIC => 'Học tập',
            self::CATEGORY_FINANCIAL => 'Tài chính',
            self::CATEGORY_TECHNICAL => 'Kỹ thuật',
            self::CATEGORY_GENERAL => 'Chung'
        ];

        return $categories[$this->category] ?? $this->category;
    }

    /**
     * Get status color for UI
     */
    public function getStatusColorAttribute()
    {
        $colors = [
            self::STATUS_OPEN => 'text-primary',
            self::STATUS_IN_PROGRESS => 'text-primary',
            self::STATUS_WAITING_STUDENT => 'text-warning',
            self::STATUS_WAITING_STAFF => 'text-warning',
            self::STATUS_RESOLVED => 'text-success',
            self::STATUS_CLOSED => 'text-secondary'
        ];

        return $colors[$this->status] ?? 'text-secondary';
    }

    /**
     * Get priority color for UI
     */
    public function getPriorityColorAttribute()
    {
        $colors = [
            self::PRIORITY_LOW => 'text-success',
            self::PRIORITY_MEDIUM => 'text-warning',
            self::PRIORITY_HIGH => 'text-danger',
            self::PRIORITY_URGENT => 'text-danger'
        ];

        return $colors[$this->priority] ?? 'text-gray-600';
    }

    /**
     * Check if ticket has unread replies for student
     */
    public function hasUnreadRepliesForStudent()
    {
        if (!$this->read_by_student_at) {
            return true;
        }

        return $this->replies()
            ->where('user_type', 'staff')
            ->where('created_at', '>', $this->read_by_student_at)
            ->exists();
    }

    /**
     * Scope for open tickets
     */
    public function scopeOpen($query)
    {
        return $query->whereIn('status', [
            self::STATUS_OPEN,
            self::STATUS_IN_PROGRESS,
            self::STATUS_WAITING_STUDENT,
            self::STATUS_WAITING_STAFF
        ]);
    }

    /**
     * Scope for closed tickets
     */
    public function scopeClosed($query)
    {
        return $query->whereIn('status', [
            self::STATUS_RESOLVED,
            self::STATUS_CLOSED
        ]);
    }
}
