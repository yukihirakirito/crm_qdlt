<?php

namespace App\Models\Feedback;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Fu\User;
use App\Models\Fu\Group;
use App\Models\Fu\Subject;
use App\Models\Fu\Term;

class StudentEvaluation extends Model
{
    use HasFactory;

    protected $table = 'student_evaluations';

    protected $fillable = [
        'student_login',
        'groupid',
        'group_name',
        'subject_code',
        'subject_name',
        'teacher_login',
        'evaluation_period',
        'period_name',
        'evaluation_date',
        'academic_performance',
        'class_participation',
        'assignment_quality',
        'teamwork_skills',
        'communication_skills',
        'attitude_behavior',
        'punctuality',
        'creativity',
        'problem_solving',
        'improvement_progress',
        'overall_score',
        'overall_rating',
        'strengths',
        'weaknesses',
        'recommendations',
        'general_comments',
        'is_final',
        'is_published'
    ];

    protected $casts = [
        'evaluation_date' => 'date',
        'academic_performance' => 'integer',
        'class_participation' => 'integer',
        'assignment_quality' => 'integer',
        'teamwork_skills' => 'integer',
        'communication_skills' => 'integer',
        'attitude_behavior' => 'integer',
        'punctuality' => 'integer',
        'creativity' => 'integer',
        'problem_solving' => 'integer',
        'improvement_progress' => 'integer',
        'overall_score' => 'decimal:1',
        'is_final' => 'boolean',
        'is_published' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationships
    public function student()
    {
        return $this->belongsTo(User::class, 'student_login', 'user_login');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_login', 'user_login');
    }

    public function group()
    {
        return $this->belongsTo(Group::class, 'groupid', 'id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_code', 'subject_code');
    }

    // Scopes
    public function scopeByTerm($query, $termId)
    {
        return $query->whereHas('group', function($q) use ($termId) {
            $q->where('pterm_id', $termId);
        });
    }

    public function scopeByTeacher($query, $teacherLogin)
    {
        return $query->where('teacher_login', $teacherLogin);
    }

    public function scopeByDepartment($query, $departmentId)
    {
        return $query->whereHas('subject', function($q) use ($departmentId) {
            $q->where('department_id', $departmentId);
        });
    }

    public function scopeByOverallRating($query, $rating)
    {
        return $query->where('overall_rating', $rating);
    }

    public function scopeByScoreRange($query, $minScore, $maxScore)
    {
        return $query->whereBetween('overall_score', [$minScore, $maxScore]);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeFinal($query)
    {
        return $query->where('is_final', true);
    }

    public function scopeByEvaluationPeriod($query, $period)
    {
        return $query->where('evaluation_period', $period);
    }

    // Accessors
    public function getStudentFullNameAttribute()
    {
        if ($this->student) {
            return trim($this->student->user_surname . ' ' . $this->student->user_middlename . ' ' . $this->student->user_givenname);
        }
        return '';
    }

    public function getTeacherFullNameAttribute()
    {
        if ($this->teacher) {
            return trim($this->teacher->user_surname . ' ' . $this->teacher->user_middlename . ' ' . $this->teacher->user_givenname);
        }
        return '';
    }

    public function getOverallRatingColorAttribute()
    {
        switch ($this->overall_rating) {
            case 'Xuất sắc':
                return 'success';
            case 'Tốt':
                return 'primary';
            case 'Khá':
                return 'info';
            case 'Trung bình':
                return 'warning';
            case 'Yếu':
                return 'danger';
            default:
                return 'secondary';
        }
    }

    public function getAverageSkillScoreAttribute()
    {
        $skills = [
            $this->academic_performance,
            $this->class_participation,
            $this->assignment_quality,
            $this->teamwork_skills,
            $this->communication_skills,
            $this->attitude_behavior,
            $this->punctuality,
            $this->creativity,
            $this->problem_solving,
            $this->improvement_progress
        ];

        $validScores = array_filter($skills, function($score) {
            return !is_null($score) && $score > 0;
        });

        return count($validScores) > 0 ? round(array_sum($validScores) / count($validScores), 1) : 0;
    }

    // Static methods
    public static function getRatingOptions()
    {
        return [
            'Excellent' => 'Xuất sắc (9.0 - 10.0)',
            'Good' => 'Tốt (8.0 - 8.9)',
            'Fair' => 'Khá (7.0 - 7.9)',
            'Average' => 'Trung bình (5.0 - 6.9)',
            'Poor' => 'Yếu (< 5.0)'
        ];
    }

    public static function getEvaluationCriteria()
    {
        return [
            'academic_performance' => 'Kết quả học tập',
            'class_participation' => 'Tham gia lớp học',
            'assignment_quality' => 'Chất lượng bài tập',
            'teamwork_skills' => 'Kỹ năng làm việc nhóm',
            'communication_skills' => 'Kỹ năng giao tiếp',
            'attitude_behavior' => 'Thái độ và hành vi',
            'punctuality' => 'Tính đúng giờ',
            'creativity' => 'Tính sáng tạo',
            'problem_solving' => 'Giải quyết vấn đề',
            'improvement_progress' => 'Tiến bộ cải thiện'
        ];
    }

    // Helper methods
    public function hasValidScores()
    {
        return !is_null($this->overall_score) && $this->overall_score > 0;
    }

    public function isCompleted()
    {
        return $this->is_final && $this->is_published;
    }

    public function getStatusBadge()
    {
        if ($this->is_published && $this->is_final) {
            return '<span class="badge badge-success">Đã hoàn thành</span>';
        } elseif ($this->is_final) {
            return '<span class="badge badge-warning">Chờ công bố</span>';
        } else {
            return '<span class="badge badge-secondary">Đang đánh giá</span>';
        }
    }
}
