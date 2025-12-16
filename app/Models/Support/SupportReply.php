<?php

namespace App\Models\Support;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportReply extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'user_code',
        'user_name',
        'user_type',
        'message',
        'is_internal',
        'attachments'
    ];

    protected $casts = [
        'is_internal' => 'boolean',
        'attachments' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // User type constants
    const USER_TYPE_STUDENT = 'student';
    const USER_TYPE_STAFF = 'staff';
    const USER_TYPE_ADMIN = 'admin';
    const USER_TYPE_TEACHER = 'teacher';

    /**
     * Get the ticket that owns this reply
     */
    public function ticket()
    {
        return $this->belongsTo(SupportTicket::class, 'ticket_id');
    }

    /**
     * Get the user that created this reply
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_code', 'user_code');
    }

    /**
     * Get user type display name
     */
    public function getUserTypeDisplayAttribute()
    {
        $types = [
            self::USER_TYPE_STUDENT => 'Sinh viên',
            self::USER_TYPE_STAFF => 'Cán bộ',
            self::USER_TYPE_ADMIN => 'Quản trị viên',
            self::USER_TYPE_TEACHER => 'Giảng viên'
        ];

        return $types[$this->user_type] ?? $this->user_type;
    }

    /**
     * Get user type color for UI
     */
    public function getUserTypeColorAttribute()
    {
        $colors = [
            self::USER_TYPE_STUDENT => 'text-blue-600 bg-blue-100',
            self::USER_TYPE_STAFF => 'text-green-600 bg-green-100',
            self::USER_TYPE_ADMIN => 'text-purple-600 bg-purple-100',
            self::USER_TYPE_TEACHER => 'text-yellow-600 bg-yellow-100'
        ];

        return $colors[$this->user_type] ?? 'text-gray-600 bg-gray-100';
    }

    /**
     * Check if reply is from student
     */
    public function isFromStudent()
    {
        return $this->user_type === self::USER_TYPE_STUDENT;
    }

    /**
     * Check if reply is from staff
     */
    public function isFromStaff()
    {
        return in_array($this->user_type, [self::USER_TYPE_STAFF, self::USER_TYPE_ADMIN]);
    }

    /**
     * Scope for public replies (not internal)
     */
    public function scopePublic($query)
    {
        return $query->where('is_internal', false);
    }

    /**
     * Scope for internal replies
     */
    public function scopeInternal($query)
    {
        return $query->where('is_internal', true);
    }

    /**
     * Scope for student replies
     */
    public function scopeFromStudent($query)
    {
        return $query->where('user_type', self::USER_TYPE_STUDENT);
    }

    /**
     * Scope for staff replies
     */
    public function scopeFromStaff($query)
    {
        return $query->whereIn('user_type', [self::USER_TYPE_STAFF, self::USER_TYPE_ADMIN]);
    }
}
