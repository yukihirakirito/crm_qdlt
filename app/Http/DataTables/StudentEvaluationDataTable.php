<?php

namespace App\Http\DataTables;

use App\Models\Feedback\StudentEvaluation;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class StudentEvaluationDataTable extends DataTable
{
    /**
     * DataTable only columns
     */
    protected $only = [
        'id',
        'student_login',
        'student_full_name',
        'student_code',
        'group_name',
        'subject_code',
        'subject_name',
        'teacher_login',
        'teacher_full_name',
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
        'average_skill_score',
        'strengths',
        'weaknesses',
        'recommendations',
        'general_comments',
        'status',
        'is_final',
        'is_published',
        'created_at',
        'updated_at',
        'department_name'
    ];

    /**
     * DataTable raw columns
     */
    protected $columns = [
        'status',
        'overall_rating',
        'overall_score',
        'average_skill_score',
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
        'improvement_progress'
    ];

    /**
     * Build datatable data
     */
    public function build()
    {
        // Get filter parameters
        $termId = request()->get('inputSemester');
        $teacherLogin = request()->get('inputTeacher');
        $departmentId = request()->get('inputDepartment');
        $overallRating = request()->get('inputOverallRating');
        $isPublished = request()->get('inputIsPublished');
        $minScore = request()->get('inputMinScore');
        $maxScore = request()->get('inputMaxScore');
        $evaluationDateFrom = request()->get('inputEvaluationDateFrom');
        $evaluationDateTo = request()->get('inputEvaluationDateTo');

        // Build query
        $query = StudentEvaluation::query()
            ->select([
                'student_evaluations.*',
                'student.user_code as student_code',
                'student.user_surname as student_surname',
                'student.user_middlename as student_middlename',
                'student.user_givenname as student_givenname',
                'teacher.user_surname as teacher_surname',
                'teacher.user_middlename as teacher_middlename',
                'teacher.user_givenname as teacher_givenname',
                'subject.department_id',
                'department.department_name',
                'list_group.pterm_id'
            ])
            ->leftJoin('user as student', 'student.user_login', '=', 'student_evaluations.student_login')
            ->leftJoin('user as teacher', 'teacher.user_login', '=', 'student_evaluations.teacher_login')
            ->leftJoin('subject', 'subject.subject_code', '=', 'student_evaluations.subject_code')
            ->leftJoin('department', 'department.id', '=', 'subject.department_id')
            ->leftJoin('list_group', 'list_group.id', '=', 'student_evaluations.groupid');

        // Apply filters
        if ($termId) {
            $query->where('list_group.pterm_id', $termId);
        }

        if ($teacherLogin) {
            $query->where('student_evaluations.teacher_login', 'LIKE', "%{$teacherLogin}%");
        }

        if ($departmentId) {
            $query->where('subject.department_id', $departmentId);
        }

        if ($overallRating) {
            $query->where('student_evaluations.overall_rating', $overallRating);
        }

        if ($isPublished !== null && $isPublished !== '') {
            $query->where('student_evaluations.is_published', $isPublished);
        }

        if ($minScore && $maxScore) {
            $query->whereBetween('student_evaluations.overall_score', [$minScore, $maxScore]);
        }

        if ($evaluationDateFrom) {
            $query->where('student_evaluations.evaluation_date', '>=', $evaluationDateFrom);
        }

        if ($evaluationDateTo) {
            $query->where('student_evaluations.evaluation_date', '<=', $evaluationDateTo);
        }

        $datatable = DataTables::of($query);

        // Add computed columns
        $datatable->addColumn('student_full_name', function($row) {
            return trim($row->student_surname . ' ' . $row->student_middlename . ' ' . $row->student_givenname);
        });

        $datatable->addColumn('teacher_full_name', function($row) {
            return trim($row->teacher_surname . ' ' . $row->teacher_middlename . ' ' . $row->teacher_givenname);
        });

        $datatable->addColumn('status', function($row) {
            if ($row->is_published && $row->is_final) {
                return '<span class="badge badge-success">Đã hoàn thành</span>';
            } elseif ($row->is_final) {
                return '<span class="badge badge-warning">Chờ công bố</span>';
            } else {
                return '<span class="badge badge-secondary">Đang đánh giá</span>';
            }
        });

        $datatable->addColumn('overall_rating', function($row) {
            if (!$row->overall_rating) return '';

            // Convert English to Vietnamese
            $ratingMap = [
                'Excellent' => 'Xuất sắc',
                'Good' => 'Tốt',
                'Fair' => 'Khá',
                'Average' => 'Trung bình',
                'Poor' => 'Yếu',
                'Xuất sắc' => 'Xuất sắc',
                'Tốt' => 'Tốt',
                'Khá' => 'Khá',
                'Trung bình' => 'Trung bình',
                'Yếu' => 'Yếu'
            ];

            $vietnameseRating = $ratingMap[$row->overall_rating] ?? $row->overall_rating;

            $colorClass = '';
            switch ($vietnameseRating) {
                case 'Xuất sắc':
                    $colorClass = 'badge-success';
                    break;
                case 'Tốt':
                    $colorClass = 'badge-primary';
                    break;
                case 'Khá':
                    $colorClass = 'badge-info';
                    break;
                case 'Trung bình':
                    $colorClass = 'badge-warning';
                    break;
                case 'Yếu':
                    $colorClass = 'badge-danger';
                    break;
                default:
                    $colorClass = 'badge-secondary';
            }

            return '<span class="badge ' . $colorClass . '">' . $vietnameseRating . '</span>';
        });

        $datatable->addColumn('overall_score', function($row) {
            return $row->overall_score ? number_format($row->overall_score, 1) : '';
        });

        $datatable->addColumn('average_skill_score', function($row) {
            $skills = [
                $row->academic_performance,
                $row->class_participation,
                $row->assignment_quality,
                $row->teamwork_skills,
                $row->communication_skills,
                $row->attitude_behavior,
                $row->punctuality,
                $row->creativity,
                $row->problem_solving,
                $row->improvement_progress
            ];

            $validScores = array_filter($skills, function($score) {
                return !is_null($score) && $score > 0;
            });

            if (count($validScores) > 0) {
                return number_format(array_sum($validScores) / count($validScores), 1);
            }
            return '';
        });

        $datatable->addColumn('evaluation_date', function($row) {
            return $row->evaluation_date ? $row->evaluation_date->format('d/m/Y') : '';
        });

        // Add skill score columns with formatting
        $skillColumns = [
            'academic_performance', 'class_participation', 'assignment_quality',
            'teamwork_skills', 'communication_skills', 'attitude_behavior',
            'punctuality', 'creativity', 'problem_solving', 'improvement_progress'
        ];

        foreach ($skillColumns as $column) {
            $datatable->addColumn($column, function($row) use ($column) {
                $score = $row->$column;
                if (is_null($score) || $score == 0) return '';
                
                $colorClass = '';
                if ($score >= 9) $colorClass = 'text-success';
                elseif ($score >= 7) $colorClass = 'text-primary';
                elseif ($score >= 5) $colorClass = 'text-warning';
                else $colorClass = 'text-danger';
                
                return '<span class="' . $colorClass . '">' . $score . '</span>';
            });
        }

        /** ================== Sort ===================== */
        $datatable->filter(function ($query) {
            return $query;
        });

        // Set raw columns to allow HTML rendering
        $datatable->rawColumns([
            'status',
            'overall_rating',
            'overall_score',
            'average_skill_score',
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
            'improvement_progress'
        ]);

        return $datatable;
    }
}
