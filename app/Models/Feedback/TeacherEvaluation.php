<?php

namespace App\Models\Feedback;

use App\Models\Feedback\EvaluationPeriod;
use App\Models\Fu\Group;
use App\Models\Fu\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherEvaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'teacher_id',
        'class_id',
        'subject_id',
        'scores',
        'total_score',
        'comment',
        'suggestions',
        'is_anonymous',
        'status',
        'submitted_at',
        'metadata'
    ];

    protected $casts = [
        'scores' => 'array',
        'metadata' => 'array',
        'submitted_at' => 'datetime',
        'is_anonymous' => 'boolean',
        'total_score' => 'decimal:2'
    ];

    // Relationships
    public function evaluationPeriod()
    {
        return $this->belongsTo(EvaluationPeriod::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function class()
    {
        return $this->belongsTo(Group::class, 'class_id');
    }

    public function getScoreByCategory($category)
    {
        $criteria = EvaluationCriteria::where('category', $category)->where('is_active', true)->get();
        $totalScore = 0;
        $count = 0;

        foreach ($criteria as $criterion) {
            if (isset($this->scores[$criterion->id])) {
                $totalScore += $this->scores[$criterion->id];
                $count++;
            }
        }

        return $count > 0 ? round($totalScore / $count, 2) : 0;
    }

    public function getStatusLabelAttribute()
    {
        switch($this->status) {
            case 'draft':
                return 'Nháp';
            case 'submitted':
                return 'Đã gửi';
            case 'locked':
                return 'Đã khóa';
            default:
                return 'Không xác định';
        }
    }
}
