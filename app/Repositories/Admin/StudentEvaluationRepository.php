<?php

namespace App\Repositories\Admin;

use App\Models\Feedback\StudentEvaluation;
use App\Models\Fu\Term;
use App\Models\Fu\Department;
use App\Models\Fu\User;
use App\Repositories\BaseRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StudentEvaluationRepository extends BaseRepository
{
    public function getModel()
    {
        return StudentEvaluation::class;
    }

    /**
     * Get data for check feedback block page
     */
    public function getCheckFeedbackBlockData(Request $request)
    {
        try {
            // Get filter options
            $terms = Term::orderBy('id', 'desc')->limit(5)->get(['id', 'term_name']);
            $departments = Department::all();
            $ratingOptions = StudentEvaluation::getRatingOptions();

            return [
                'terms' => $terms,
                'departments' => $departments,
                'rating_options' => $ratingOptions,
            ];
        } catch (\Exception $e) {
            Log::error('Error getting check feedback block data: ' . $e->getMessage());
            return [
                'terms' => collect(),
                'departments' => collect(),
                'rating_options' => [],
            ];
        }
    }

    /**
     * Get evaluation periods for filter
     */
    public function getEvaluationPeriods()
    {
        $periods = StudentEvaluation::select('evaluation_period')
            ->whereNotNull('evaluation_period')
            ->where('evaluation_period', '!=', '')
            ->distinct()
            ->orderBy('evaluation_period')
            ->pluck('evaluation_period');

        // Convert to Vietnamese for display
        $periodMap = [
            'midterm' => 'Giữa kỳ',
            'final' => 'Cuối kỳ',
            'monthly_1' => 'Tháng 1',
            'monthly_2' => 'Tháng 2',
            'monthly_3' => 'Tháng 3',
            'project_1' => 'Dự án 1',
            'project_2' => 'Dự án 2',
            'assignment_1' => 'Bài tập 1',
            'assignment_2' => 'Bài tập 2',
            'quiz_1' => 'Kiểm tra 1',
            'quiz_2' => 'Kiểm tra 2',
            'presentation' => 'Thuyết trình',
            'lab' => 'Thực hành',
            'workshop' => 'Workshop'
        ];

        $result = collect();
        foreach ($periods as $period) {
            $result->put($period, $periodMap[$period] ?? $period);
        }

        return $result;
    }

    /**
     * Get statistics for dashboard
     */
    public function getStatistics($termId = null)
    {
        try {
            $query = StudentEvaluation::query();
            
            if ($termId) {
                $query->byTerm($termId);
            }

            $totalEvaluations = $query->count();
            $completedEvaluations = $query->where('is_final', true)->where('is_published', true)->count();
            $pendingEvaluations = $query->where('is_final', false)->count();

            // Rating distribution
            $ratingDistribution = $query->select('overall_rating', DB::raw('count(*) as count'))
                ->whereNotNull('overall_rating')
                ->groupBy('overall_rating')
                ->pluck('count', 'overall_rating')
                ->toArray();

            // Average scores by criteria
            $averageScores = $query->select([
                DB::raw('AVG(academic_performance) as academic_performance'),
                DB::raw('AVG(class_participation) as class_participation'),
                DB::raw('AVG(assignment_quality) as assignment_quality'),
                DB::raw('AVG(teamwork_skills) as teamwork_skills'),
                DB::raw('AVG(communication_skills) as communication_skills'),
                DB::raw('AVG(attitude_behavior) as attitude_behavior'),
                DB::raw('AVG(punctuality) as punctuality'),
                DB::raw('AVG(creativity) as creativity'),
                DB::raw('AVG(problem_solving) as problem_solving'),
                DB::raw('AVG(improvement_progress) as improvement_progress'),
                DB::raw('AVG(overall_score) as overall_score')
            ])->first();

            return [
                'total_evaluations' => $totalEvaluations,
                'completed_evaluations' => $completedEvaluations,
                'pending_evaluations' => $pendingEvaluations,
                'completion_rate' => $totalEvaluations > 0 ? round(($completedEvaluations / $totalEvaluations) * 100, 1) : 0,
                'rating_distribution' => $ratingDistribution,
                'average_scores' => $averageScores
            ];
        } catch (\Exception $e) {
            Log::error('Error getting statistics: ' . $e->getMessage());
            return [
                'total_evaluations' => 0,
                'completed_evaluations' => 0,
                'pending_evaluations' => 0,
                'completion_rate' => 0,
                'rating_distribution' => [],
                'average_scores' => null
            ];
        }
    }

    /**
     * Get teacher performance summary
     */
    public function getTeacherPerformance($termId = null, $departmentId = null)
    {
        try {
            $query = StudentEvaluation::query()
                ->select([
                    'teacher_login',
                    DB::raw('COUNT(*) as total_evaluations'),
                    DB::raw('AVG(overall_score) as average_score'),
                    DB::raw('COUNT(CASE WHEN overall_rating = "Xuất sắc" THEN 1 END) as excellent_count'),
                    DB::raw('COUNT(CASE WHEN overall_rating = "Tốt" THEN 1 END) as good_count'),
                    DB::raw('COUNT(CASE WHEN overall_rating = "Khá" THEN 1 END) as fair_count'),
                    DB::raw('COUNT(CASE WHEN overall_rating = "Trung bình" THEN 1 END) as average_count'),
                    DB::raw('COUNT(CASE WHEN overall_rating = "Yếu" THEN 1 END) as poor_count')
                ])
                ->leftJoin('user as teacher', 'teacher.user_login', '=', 'student_evaluations.teacher_login')
                ->leftJoin('subject', 'subject.subject_code', '=', 'student_evaluations.subject_code');

            if ($termId) {
                $query->byTerm($termId);
            }

            if ($departmentId) {
                $query->where('subject.department_id', $departmentId);
            }

            $results = $query->groupBy('teacher_login')
                ->orderBy('average_score', 'desc')
                ->get();

            // Add teacher names
            $teacherLogins = $results->pluck('teacher_login')->toArray();
            $teachers = User::whereIn('user_login', $teacherLogins)
                ->get(['user_login', 'user_surname', 'user_middlename', 'user_givenname'])
                ->keyBy('user_login');

            foreach ($results as $result) {
                $teacher = $teachers->get($result->teacher_login);
                if ($teacher) {
                    $result->teacher_name = trim($teacher->user_surname . ' ' . $teacher->user_middlename . ' ' . $teacher->user_givenname);
                } else {
                    $result->teacher_name = $result->teacher_login;
                }
            }

            return $results;
        } catch (\Exception $e) {
            Log::error('Error getting teacher performance: ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * Export data for Excel
     */
    public function getExportData($filters = [])
    {
        try {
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
                    'department.department_name'
                ])
                ->leftJoin('user as student', 'student.user_login', '=', 'student_evaluations.student_login')
                ->leftJoin('user as teacher', 'teacher.user_login', '=', 'student_evaluations.teacher_login')
                ->leftJoin('subject', 'subject.subject_code', '=', 'student_evaluations.subject_code')
                ->leftJoin('department', 'department.id', '=', 'subject.department_id')
                ->leftJoin('list_group', 'list_group.id', '=', 'student_evaluations.groupid');

            // Apply filters
            if (isset($filters['term_id']) && $filters['term_id']) {
                $query->where('list_group.pterm_id', $filters['term_id']);
            }

            if (isset($filters['teacher_login']) && $filters['teacher_login']) {
                $query->where('student_evaluations.teacher_login', 'LIKE', "%{$filters['teacher_login']}%");
            }

            if (isset($filters['department_id']) && $filters['department_id']) {
                $query->where('subject.department_id', $filters['department_id']);
            }

            if (isset($filters['overall_rating']) && $filters['overall_rating']) {
                $query->where('student_evaluations.overall_rating', $filters['overall_rating']);
            }

            if (isset($filters['evaluation_period']) && $filters['evaluation_period']) {
                $query->where('student_evaluations.evaluation_period', 'LIKE', "%{$filters['evaluation_period']}%");
            }

            if (isset($filters['is_published']) && $filters['is_published'] !== null) {
                $query->where('student_evaluations.is_published', $filters['is_published']);
            }

            if (isset($filters['evaluation_date_from']) && $filters['evaluation_date_from']) {
                $query->where('student_evaluations.evaluation_date', '>=', $filters['evaluation_date_from']);
            }

            if (isset($filters['evaluation_date_to']) && $filters['evaluation_date_to']) {
                $query->where('student_evaluations.evaluation_date', '<=', $filters['evaluation_date_to']);
            }

            return $query->orderBy('student_evaluations.evaluation_date', 'desc')
                ->orderBy('student_evaluations.created_at', 'desc')
                ->get();
        } catch (\Exception $e) {
            Log::error('Error getting export data: ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * Update evaluation status
     */
    public function updateEvaluationStatus($id, $isFinal = null, $isPublished = null)
    {
        try {
            $evaluation = StudentEvaluation::find($id);
            if (!$evaluation) {
                return ['success' => false, 'message' => 'Không tìm thấy đánh giá'];
            }

            if ($isFinal !== null) {
                $evaluation->is_final = $isFinal;
            }

            if ($isPublished !== null) {
                $evaluation->is_published = $isPublished;
            }

            $evaluation->save();

            return ['success' => true, 'message' => 'Cập nhật trạng thái thành công'];
        } catch (\Exception $e) {
            Log::error('Error updating evaluation status: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Có lỗi xảy ra khi cập nhật'];
        }
    }

    /**
     * Bulk update evaluation status
     */
    public function bulkUpdateStatus($ids, $isFinal = null, $isPublished = null)
    {
        try {
            $updateData = [];
            
            if ($isFinal !== null) {
                $updateData['is_final'] = $isFinal;
            }

            if ($isPublished !== null) {
                $updateData['is_published'] = $isPublished;
            }

            if (empty($updateData)) {
                return ['success' => false, 'message' => 'Không có dữ liệu để cập nhật'];
            }

            $updateData['updated_at'] = now();

            $affected = StudentEvaluation::whereIn('id', $ids)->update($updateData);

            return [
                'success' => true, 
                'message' => "Đã cập nhật {$affected} đánh giá thành công"
            ];
        } catch (\Exception $e) {
            Log::error('Error bulk updating evaluation status: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Có lỗi xảy ra khi cập nhật hàng loạt'];
        }
    }
}
