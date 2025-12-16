<?php

namespace App\Models\Sms;

use App\Models\Fu\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Account extends Model
{
    use HasFactory;

    protected $fillable = [
        'account', 'phone', 'student_login', 'student_code', 'student_name',
        'owner_type', 'owner_name', 'owner_email', 'owner_id_number', 'owner_id_issue_date', 'owner_id_issue_place', 'relationship',
        'is_active', 'telco', 'balance',
        'eos_date', 'created_on', 'notified', 'zalo_activated', 'followed',
        'zalo_welcome', 'del', 'grade'
    ];

    protected $table = 'account';
    public $timestamps = false;

    protected $casts = [
        'owner_type' => 'integer',
        'is_active' => 'boolean',
        'balance' => 'decimal:2',
        'notified' => 'boolean',
        'zalo_activated' => 'boolean',
        'followed' => 'boolean',
        'zalo_welcome' => 'boolean',
        'del' => 'boolean',
        'owner_id_issue_date' => 'date'
    ];

    // Constants for owner_type (0: SV, 1: BỐ, 2: MẸ, 3: Người giám hộ)
    public const OWNER_TYPE_STUDENT = 0;
    public const OWNER_TYPE_FATHER  = 1; // Bố
    public const OWNER_TYPE_MOTHER  = 2; // Mẹ
    public const OWNER_TYPE_GUARDIAN = 3; // Người giám hộ
    // Backward compatibility alias (deprecated): use scopeParents instead
    public const OWNER_TYPE_PARENT = self::OWNER_TYPE_FATHER;

    /**
     * Relationship with User by student_code
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'student_code', 'user_code');
    }

    /**
     * Relationship with User by student_login
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'student_login', 'user_login');
    }

    /**
     * Scope for parent accounts
     */
    public function scopeParents($query)
    {
        return $query->where('owner_type', self::OWNER_TYPE_PARENT);
    }

    /**
     * Scope for active accounts
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get owner type name
     */
    public function getOwnerTypeNameAttribute()
    {
        switch ($this->owner_type) {
            case self::OWNER_TYPE_STUDENT:
                return 'Sinh viên';
            case self::OWNER_TYPE_MOTHER:
                return 'Mẹ';
            case self::OWNER_TYPE_FATHER:
                return 'Bố';
            case self::OWNER_TYPE_GUARDIAN:
                return 'Người giám hộ';
            default:
                return 'Không xác định';
        }
    }

    /**
     * Get formatted phone number
     */
    public function getFormattedPhoneAttribute()
    {
        if (!$this->phone) return '';

        $phone = preg_replace('/\D/', '', $this->phone);
        if (strlen($phone) == 10 && substr($phone, 0, 1) == '0') {
            return substr($phone, 0, 4) . ' ' . substr($phone, 4, 3) . ' ' . substr($phone, 7);
        }
        return $this->phone;
    }

    /**
     * Check if account is parent
     */
    public function isParent()
    {
        return $this->owner_type == self::OWNER_TYPE_PARENT;
    }

    /**
     * Get parent account for a student
     */
    public static function getParentAccount($studentLogin)
    {
        return self::where('student_login', $studentLogin)
            ->where('owner_type', self::OWNER_TYPE_PARENT)
            ->where('is_active', true)
            ->first();
    }
}