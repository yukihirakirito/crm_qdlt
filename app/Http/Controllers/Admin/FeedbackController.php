<?php

namespace App\Http\Controllers\Admin;

use App\Exports\Feedback\BlockReviewExport;
use App\Exports\Feedback\StudentEvaluationExport;
use Illuminate\Support\Facades\Log;
use App\Repositories\Admin\FeedbackRepository;
use App\Repositories\Admin\StudentEvaluationRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\DataTables\FeedbackBlockDataTable;
use App\Http\DataTables\StudentEvaluationDataTable;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Fu\GroupMember;
use App\Models\Fu\Department;
use App\Models\Fu\Term;
use App\Models\Fu\Block;
use App\Http\DataTables\FeedbackdataTable;
use App\Models\Feedback\StudentEvaluation;
use Carbon\Carbon;

class FeedbackController extends Controller
{
    public const searchBySemester = 1;
    private FeedbackRepository $FeedbackRepository;
    private StudentEvaluationRepository $studentEvaluationRepository;

    public function __construct(
        FeedbackRepository $feedbackRepository,
        StudentEvaluationRepository $studentEvaluationRepository
    ) {
        $this->FeedbackRepository = $feedbackRepository;
        $this->studentEvaluationRepository = $studentEvaluationRepository;
    }

    public function index(Request $request)
    {
        return $this->FeedbackRepository->index($request);
    }

    public function getGroupByTerm(Request $request)
    {
        return $this->FeedbackRepository->getGroupByTerm($request);
    }

    public function getBlockNameByTerm(Request $request)
    {
        return $this->FeedbackRepository->getBlockNameByTerm($request);
    }

    public function getFeedback(Request $request)
    {
        return $this->FeedbackRepository->getFeedback($request);
    }

    public function viewFeedback($id)
    {
        return $this->FeedbackRepository->viewFeedback($id);
    }

    public function updateStatusById(Request $request)
    {
        return $this->FeedbackRepository->updateStatusById($request);
    }

    public function updateHitById(Request $request)
    {
        return $this->FeedbackRepository->updateHitById($request);
    }

    public function synAllCurrentClass(Request $request)
    {
        return $this->FeedbackRepository->synAllCurrentClass($request);
    }

    public function feedbackRole(Request $request)
    {
        return $this->FeedbackRepository->feedbackRole($request);
    }

    public function feedbackRoleEdit($id)
    {
        return $this->FeedbackRepository->feedbackRoleEdit($id);
    }

    public function feedbackRoleStore(Request $request)
    {
        return $this->FeedbackRepository->feedbackRoleStore($request);
    }

    private function getResultFeedbackBlock($request)
    {
        $teacher_login = isset(request()->inputTeacher) ? request()->inputTeacher : null;
        $term_id = isset(request()->inputSemester) ? request()->inputSemester : null;
        $department_id = isset(request()->inputDepartment) ? request()->inputDepartment : null;
        $is_review = isset(request()->inputIsReviewChecked) ? request()->inputIsReviewChecked : null;

        $query_GroupMember = GroupMember::query();
        $query_GroupMember->leftjoin('list_group', 'list_group.id', '=', 'group_member.groupid');
        $query_GroupMember->leftjoin('user as teacher', 'teacher.user_login', '=', 'group_member.leader_login');
        $query_GroupMember->leftjoin('user as student', 'student.user_login', '=', 'group_member.member_login');
        $query_GroupMember->leftjoin('department', 'department.id', '=', 'list_group.department_id');
        
        if($teacher_login != null && $teacher_login != '') {
            $query_GroupMember->where('list_group.teacher', $teacher_login);
        }

        if($term_id) {
            $query_GroupMember->where('list_group.pterm_id', $term_id);
        }

        if($department_id) {
            $query_GroupMember->where('list_group.department_id', $department_id);
        }

        if ($is_review != null && $is_review != '') {
            switch ($is_review) {
                case 0:
                    $query_GroupMember->where('list_group.danh_gia', '=', 0);
                    break;
                case 1:
                    $query_GroupMember->where('list_group.danh_gia', '>', 0);
                    break;
                default:
                    break;
            }
        }

        $query_GroupMember = $query_GroupMember->orderBy('group_member.groupid', 'desc')
            ->get([
                'list_group.id as group_id',
                'group_member.member_login as student_login',
                'list_group.group_name as group_name',
                'list_group.danh_gia as is_reviewed',
                'list_group.pterm_name as term_name',
                'list_group.pterm_id as term_id',
                'list_group.block_id as block_id',
                'list_group.block_name as block_name',
                'list_group.start_date as start_date',
                'list_group.end_date as end_date',
                'list_group.psubject_name as subject_name',
                'list_group.psubject_code as subject_code',
                'group_member.loai as evaluation_norm',
                'list_group.teacher as teacher_login',
                'list_group.group_fb_comment as group_fb_comment',
                'teacher.user_surname as teacher_surname',
                'teacher.user_middlename as teacher_middlename',
                'teacher.user_givenname as teacher_givenname',
                'student.user_code as student_user_code',
                'student.user_surname as student_surname',
                'student.user_middlename as student_middlename',
                'student.user_givenname as student_givenname',
                'department.department_name',
                'group_member.note as note',
                'group_member.note_comment as evaluation_note',
                'group_member.time_evaluate as time_evaluate'
            ])
            ->toArray();
        return $query_GroupMember;
    }

    public function checkFeedbackBlock(Request $request)
    {
        $all_terms = Term::orderBy('id', 'desc')->limit(5)->get(['id', 'term_name']);
        $all_department = Department::all(['id', 'department_name'])->toArray();
        $all_blocks = [];
        $data = [];
        $data = $this->getResultFeedbackBlock($request);
        if ($request->input('action') === 'export') {
            try {
                return Excel::download(new BlockReviewExport($data), 'feedback-block.xlsx');
            } catch (\Throwable $th) {
                Log::error('Error exporting feedback block', [
                    'function' => 'checkFeedbackBlock',
                    'line'     => $th->getLine(),
                    'message'  => $th->getMessage(),
                ]);
            }
        }
        return view('admin_v1.feedback.check_feedback', [
            'all_terms' => $all_terms,
            'all_blocks' => $all_blocks,
            'all_groups_by_name' => [],
            'all_department' => $all_department,
        ]);
    }

    public function searchGroup(Request $request)
    {
        $query_GroupMember = [];
        $all_blocks = [];
        $list_department = Department::all(['id', 'department_name'])->toArray();
        if (isset($request->term)) {
            $choosen_term = $request->term;
        } else {
            $date = Carbon::now()->subDays()->toDateTimeString();
            $choosen_term = Term::whereDate('term.startday', '<=', $date)
                ->whereDate('term.endday', '>=', $date)->pluck('id')[0];
        }
        $all_blocks = Block::where('term_id', $choosen_term)->get(['id', 'block_name', 'start_day', 'end_day']);
        $all_terms = Term::orderBy('id', 'desc')->limit(5)->get(['id', 'term_name']);
        return view('admin_v1.feedback.check_feedback', [
            'data' => $query_GroupMember,
            'all_terms' => $all_terms,
            'all_department' => $list_department,
            'all_blocks' => $all_blocks,
        ]);
    }

    public function updateFeedback(Request $request)
    {
        return $this->FeedbackRepository->updateFeedback($request);
    }

    /**
     * Datatable ajax request
     *
     * @return \Illuminate\Http\FeedbackdataTable
     */
    public function datatable(FeedbackdataTable $datatable)
    {
        return $datatable->build()->toJson();
    }
    /**
     * Datatable ajax request
     *
     * @return \Illuminate\Http\FeedbackdataTable
     */
    public function datatableFeedbackBlock(FeedbackBlockDataTable $datatable)
    {
        return $datatable->build()->toJson();
    }

    /**
     * Student Evaluation - Check feedback block page
     */
    public function checkStudentEvaluations(Request $request)
    {
        $data = $this->studentEvaluationRepository->getCheckFeedbackBlockData($request);
        $statistics = $this->studentEvaluationRepository->getStatistics($request->get('inputSemester'));

        return view('admin_v1.feedback.check_student_evaluations', array_merge($data, [
            'statistics' => $statistics
        ]));
    }

    /**
     * Student Evaluation DataTable
     */
    public function datatableStudentEvaluations(StudentEvaluationDataTable $datatable)
    {
        return $datatable->build()->toJson();
    }

    /**
     * Export Student Evaluations
     */
    public function exportStudentEvaluations(Request $request)
    {
        try {
            $filters = [
                'term_id' => $request->get('inputSemester'),
                'teacher_login' => $request->get('inputTeacher'),
                'department_id' => $request->get('inputDepartment'),
                'overall_rating' => $request->get('inputOverallRating'),
                'evaluation_period' => $request->get('inputEvaluationPeriod'),
                'is_published' => $request->get('inputIsPublished'),
                'evaluation_date_from' => $request->get('inputEvaluationDateFrom'),
                'evaluation_date_to' => $request->get('inputEvaluationDateTo')
            ];

            $data = $this->studentEvaluationRepository->getExportData($filters);
            $termName = 'All';

            if ($filters['term_id']) {
                $term = Term::find($filters['term_id']);
                $termName = $term ? $term->term_name : 'Unknown';
            }

            return Excel::download(
                new StudentEvaluationExport($data),
                "student-evaluations-{$termName}-" . date('Y-m-d') . ".xlsx"
            );
        } catch (\Exception $e) {
            Log::error('Error exporting student evaluations: ' . $e->getMessage());
            return back()->with('error', 'Có lỗi xảy ra khi xuất dữ liệu');
        }
    }

    /**
     * Update evaluation status
     */
    public function updateEvaluationStatus(Request $request)
    {
        $result = $this->studentEvaluationRepository->updateEvaluationStatus(
            $request->get('id'),
            $request->get('is_final'),
            $request->get('is_published')
        );

        return response()->json($result);
    }

    /**
     * Bulk update evaluation status
     */
    public function bulkUpdateEvaluationStatus(Request $request)
    {
        $result = $this->studentEvaluationRepository->bulkUpdateStatus(
            $request->get('ids', []),
            $request->get('is_final'),
            $request->get('is_published')
        );

        return response()->json($result);
    }

    /**
     * Get teacher performance data
     */
    public function getTeacherPerformance(Request $request)
    {
        $data = $this->studentEvaluationRepository->getTeacherPerformance(
            $request->get('term_id'),
            $request->get('department_id')
        );

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Get evaluation detail
     */
    public function getEvaluationDetail($id)
    {
        try {
            $evaluation = StudentEvaluation::with(['student', 'teacher', 'group', 'subject.department'])
                ->find($id);

            if (!$evaluation) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy đánh giá'
                ], 404);
            }

            // Convert English ratings to Vietnamese
            $ratingMap = [
                'Excellent' => 'Xuất sắc',
                'Good' => 'Tốt',
                'Fair' => 'Khá',
                'Average' => 'Trung bình',
                'Poor' => 'Yếu'
            ];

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

            $evaluation->overall_rating_vn = $ratingMap[$evaluation->overall_rating] ?? $evaluation->overall_rating;
            $evaluation->evaluation_period_vn = $periodMap[$evaluation->evaluation_period] ?? $evaluation->evaluation_period;

            return response()->json([
                'success' => true,
                'data' => $evaluation
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting evaluation detail: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi lấy chi tiết đánh giá'
            ], 500);
        }
    }

    public function showFeedbackDetail($id)
    {
        return $this->FeedbackRepository->showFeedbackDetail($id);
    }

    public function showFeedbackGroupList(Request $request)
    {
        return $this->FeedbackRepository->showFeedbackGroupList($request);
    }
}
