<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PriorityObject extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'priority_objects';

    protected $fillable = [
        'student_code',
        'student_name',
        'student_class',
        'student_major',
        'priority_type',
        'priority_description',
        'priority_percentage',
        'priority_amount',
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
        'priority_percentage' => 'decimal:2',
        'priority_amount' => 'decimal:2'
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

    public function scopeByPriorityType($query, $priorityType)
    {
        return $query->where('priority_type', $priorityType);
    }

    // Accessor methods
    public function getStatusTextAttribute()
    {
        $statuses = [
            0 => 'Không hoạt động',
            1 => 'Hoạt động',
            2 => 'Tạm dừng'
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

    // Static methods
    public static function getPriorityTypes()
    {
        return [
            'con_liet_si' => 'Con liệt sĩ',
            'con_thuong_binh' => 'Con thương binh',
            'dan_toc_thieu_so' => 'Dân tộc thiểu số',
            'vung_kho_khan' => 'Vùng khó khăn',
            'hoan_canh_dac_biet' => 'Hoàn cảnh đặc biệt',
            'uu_tien_khac' => 'Ưu tiên khác'
        ];
    }

    public static function getStatusOptions()
    {
        return [
            0 => 'Không hoạt động',
            1 => 'Hoạt động',
            2 => 'Tạm dừng'
        ];
    }
}
