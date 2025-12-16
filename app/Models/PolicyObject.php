<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PolicyObject extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'policy_objects';

    protected $fillable = [
        'student_code',
        'student_name',
        'student_class',
        'student_major',
        'policy_type',
        'policy_description',
        'support_percentage',
        'support_amount',
        'support_frequency',
        'eligibility_criteria',
        'min_gpa',
        'family_situation',
        'family_income',
        'document_number',
        'document_date',
        'document_place',
        'valid_from',
        'valid_to',
        'term_code',
        'academic_year',
        'status',
        'note',
        'created_by',
        'approved_by',
        'approved_at'
    ];

    protected $casts = [
        'document_date' => 'date',
        'valid_from' => 'date',
        'valid_to' => 'date',
        'approved_at' => 'datetime',
        'support_percentage' => 'decimal:2',
        'support_amount' => 'decimal:2',
        'min_gpa' => 'decimal:2',
        'family_income' => 'decimal:2'
    ];

    // Scope methods
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeByTerm($query, $termCode)
    {
        return $query->where('term_code', $termCode);
    }

    public function scopeByAcademicYear($query, $academicYear)
    {
        return $query->where('academic_year', $academicYear);
    }

    public function scopeByPolicyType($query, $policyType)
    {
        return $query->where('policy_type', $policyType);
    }

    public function scopeByIncomeRange($query, $minIncome, $maxIncome)
    {
        return $query->whereBetween('family_income', [$minIncome, $maxIncome]);
    }

    // Accessor methods
    public function getStatusTextAttribute()
    {
        $statuses = [
            0 => 'Không hoạt động',
            1 => 'Hoạt động',
            2 => 'Tạm dừng',
            3 => 'Hết hạn'
        ];

        return $statuses[$this->status] ?? 'Không xác định';
    }

    public function getIsValidAttribute()
    {
        $now = now()->toDateString();
        
        if ($this->valid_from && $this->valid_to) {
            return $now >= $this->valid_from && $now <= $this->valid_to;
        }
        
        if ($this->valid_from) {
            return $now >= $this->valid_from;
        }
        
        if ($this->valid_to) {
            return $now <= $this->valid_to;
        }
        
        return true;
    }

    public function getIsEligibleAttribute()
    {
        // Kiểm tra điều kiện GPA nếu có
        if ($this->min_gpa && $this->current_gpa < $this->min_gpa) {
            return false;
        }
        
        // Kiểm tra thời hạn hiệu lực
        if (!$this->is_valid) {
            return false;
        }
        
        // Kiểm tra trạng thái
        if ($this->status !== 1) {
            return false;
        }
        
        return true;
    }

    // Static methods
    public static function getPolicyTypes()
    {
        return [
            'hoc_bong_khuyenkhich' => 'Học bổng khuyến khích học tập',
            'hoc_bong_xahoi' => 'Học bổng xã hội',
            'ho_tro_hoc_phi' => 'Hỗ trợ học phí',
            'ho_tro_sinh_hoat' => 'Hỗ trợ sinh hoạt phí',
            'mien_giam_hoc_phi' => 'Miễn giảm học phí',
            'ho_tro_o_xa' => 'Hỗ trợ ở ký túc xá',
            'chinh_sach_khac' => 'Chính sách khác'
        ];
    }

    public static function getSupportFrequencies()
    {
        return [
            'thang' => 'Hàng tháng',
            'hoc_ky' => 'Mỗi học kỳ',
            'nam_hoc' => 'Mỗi năm học',
            'mot_lan' => 'Một lần'
        ];
    }

    public static function getStatusOptions()
    {
        return [
            0 => 'Không hoạt động',
            1 => 'Hoạt động',
            2 => 'Tạm dừng',
            3 => 'Hết hạn'
        ];
    }
}
