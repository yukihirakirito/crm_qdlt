<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fu\User;
// Sử dụng bảng trực tiếp vì model có thể chưa được tạo
// Sử dụng DB facade thay vì model
use App\Models\Dra\CurriCulum;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Lấy dữ liệu tổng quan cho dashboard
     */
    public function getDashboardData(Request $request)
    {
        try {
            $data = [
                'overview' => $this->getOverviewStats(),
                'student_status_distribution' => $this->getStudentStatusDistribution(),
                'attendance_trends' => $this->getAttendanceTrends(),
                'course_completion_rates' => $this->getCourseCompletionRates(),
                'financial_overview' => $this->getFinancialOverview(),
                'graduation_pipeline' => $this->getGraduationPipeline(),
                'term_activity' => $this->getTermActivity(),
                'debt_status' => $this->getDebtStatus(),
            ];

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi lấy dữ liệu dashboard: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Thống kê tổng quan hệ thống
     */
    private function getOverviewStats()
    {
        // Tổng số sinh viên
        $totalStudents = User::where('user_level', 3)->count();

        // Tổng số khóa học đang hoạt động
        $activeCourses = DB::table('course')->count();

        // Tổng số lớp học
        $totalGroups = DB::table('list_group')->count();

        // Tổng số hoạt động học tập trong tháng
        $monthlyActivities = DB::table('activity')
            ->whereMonth('day', Carbon::now()->month)
            ->whereYear('day', Carbon::now()->year)
            ->count();

        // Tỷ lệ điểm danh trung bình trong tháng
        $attendanceRate = $this->calculateAttendanceRate();

        // Số sinh viên tốt nghiệp trong năm
        $graduatesThisYear = DB::table('graduation_campaign_users')
            ->whereYear('created_at', Carbon::now()->year)
            ->count();

        return [
            'total_students' => $totalStudents,
            'active_courses' => $activeCourses,
            'total_groups' => $totalGroups,
            'monthly_activities' => $monthlyActivities,
            'attendance_rate' => $attendanceRate,
            'graduates_this_year' => $graduatesThisYear,
        ];
    }

    /**
     * Tính tỷ lệ điểm danh trung bình
     */
    private function calculateAttendanceRate()
    {
        $totalAttendance = DB::table('attendance')
            ->whereMonth('day', Carbon::now()->month)
            ->whereYear('day', Carbon::now()->year)
            ->count();

        $presentAttendance = DB::table('attendance')
            ->whereMonth('day', Carbon::now()->month)
            ->whereYear('day', Carbon::now()->year)
            ->where('val', 1) // 1 = có mặt
            ->count();

        return $totalAttendance > 0 ? round(($presentAttendance / $totalAttendance) * 100, 1) : 0;
    }

    /**
     * Phân bố trạng thái sinh viên
     */
    private function getStudentStatusDistribution()
    {
        $statusCounts = DB::table('user')
            ->where('user_level', 3)
            ->select('study_status', DB::raw('count(*) as count'))
            ->groupBy('study_status')
            ->get();

        $labels = [];
        $series = [];
        $colors = ['#28a745', '#ffc107', '#dc3545', '#6c757d', '#17a2b8'];

        $statusMap = [
            1 => 'Đang học',
            2 => 'Tạm nghỉ',
            3 => 'Thôi học',
            4 => 'Tốt nghiệp',
            0 => 'Chưa xác định'
        ];

        foreach ($statusCounts as $status) {
            $labels[] = $statusMap[$status->study_status] ?? 'Khác';
            $series[] = $status->count;
        }

        return [
            'labels' => $labels,
            'series' => $series,
            'colors' => $colors
        ];
    }



    /**
     * Xu hướng điểm danh theo thời gian
     */
    private function getAttendanceTrends()
    {
        $weeks = [];
        $attendanceRates = [];

        for ($i = 6; $i >= 0; $i--) {
            $weekStart = Carbon::now()->subWeeks($i)->startOfWeek();
            $weekEnd = Carbon::now()->subWeeks($i)->endOfWeek();

            $weeks[] = $weekStart->format('d/m');

            $totalAttendance = DB::table('attendance')
                ->whereBetween('day', [$weekStart, $weekEnd])
                ->count();

            $presentAttendance = DB::table('attendance')
                ->whereBetween('day', [$weekStart, $weekEnd])
                ->where('val', 1)
                ->count();

            $rate = $totalAttendance > 0 ? round(($presentAttendance / $totalAttendance) * 100, 1) : 0;
            $attendanceRates[] = $rate;
        }

        return [
            'categories' => $weeks,
            'attendance_rates' => $attendanceRates
        ];
    }

    /**
     * Tỷ lệ hoàn thành khóa học
     */
    private function getCourseCompletionRates()
    {
        $terms = DB::table('term')
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        $termNames = [];
        $completionRates = [];

        foreach ($terms as $term) {
            $termNames[] = $term->term_name ?? "Kỳ {$term->id}";

            $totalEnrollments = DB::table('group_member')
                ->join('list_group', 'group_member.groupid', '=', 'list_group.id')
                ->join('course', 'list_group.body_id', '=', 'course.id')
                ->where('course.term_id', $term->id)
                ->count();

            $completedCourses = DB::table('t7_course_result')
                ->where('term_id', $term->id)
                ->where('val', '>=', 5)
                ->count();

            $rate = $totalEnrollments > 0 ? round(($completedCourses / $totalEnrollments) * 100, 1) : 0;
            $completionRates[] = $rate;
        }

        return [
            'categories' => array_reverse($termNames),
            'completion_rates' => array_reverse($completionRates)
        ];
    }

    /**
     * Tổng quan tài chính
     */
    private function getFinancialOverview()
    {
        $months = [];
        $revenue = [];
        $expenses = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $months[] = $month->format('m/Y');

            // Doanh thu từ nạp tiền ví
            $monthRevenue = DB::table('wallet_transactions')
                ->where('transaction_type', 'deposit')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->sum('amount');

            // Chi phí từ rút tiền và thanh toán
            $monthExpenses = DB::table('wallet_transactions')
                ->whereIn('transaction_type', ['withdraw', 'payment'])
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->sum('amount');

            $revenue[] = round($monthRevenue / 1000000, 2);
            $expenses[] = round($monthExpenses / 1000000, 2);
        }

        return [
            'categories' => $months,
            'revenue' => $revenue,
            'expenses' => $expenses
        ];
    }

    /**
     * Pipeline tốt nghiệp
     */
    private function getGraduationPipeline()
    {
        // Sinh viên sắp tốt nghiệp (năm cuối)
        $nearGraduation = DB::table('user')
            ->where('user_level', 3)
            ->where('study_status', 1) // Đang học
            ->whereRaw('YEAR(CURDATE()) - YEAR(created_date) >= 3') // Học >= 3 năm
            ->count();

        // Sinh viên đã tốt nghiệp trong năm
        $graduated = DB::table('graduation_campaign_users')
            ->whereYear('created_at', Carbon::now()->year)
            ->count();

        // Sinh viên có nguy cơ bỏ học (nhiều môn không đạt)
        $atRisk = DB::table('user')
            ->join('t7_course_result', 'user.user_login', '=', 't7_course_result.student_login')
            ->where('user.user_level', 3)
            ->where('user.study_status', 1)
            ->where('t7_course_result.val', '<', 5)
            ->select('user.user_login')
            ->groupBy('user.user_login')
            ->havingRaw('COUNT(*) >= 3') // >= 3 môn không đạt
            ->get()
            ->count();

        return [
            'labels' => ['Sắp tốt nghiệp', 'Đã tốt nghiệp', 'Nguy cơ bỏ học'],
            'series' => [$nearGraduation, $graduated, $atRisk],
            'colors' => ['#28a745', '#17a2b8', '#dc3545']
        ];
    }

    /**
     * Hoạt động theo kỳ học
     */
    private function getTermActivity()
    {
        $currentTerm = DB::table('term')->orderBy('id', 'desc')->first();

        if (!$currentTerm) {
            return [
                'current_term' => 'Chưa có kỳ học',
                'total_courses' => 0,
                'total_groups' => 0,
                'total_activities' => 0,
                'active_students' => 0
            ];
        }

        $totalCourses = DB::table('course')
            ->where('term_id', $currentTerm->id)
            ->count();

        $totalGroups = DB::table('list_group')
            ->join('course', 'list_group.body_id', '=', 'course.id')
            ->where('course.term_id', $currentTerm->id)
            ->count();

        $totalActivities = DB::table('activity')
            ->join('list_group', 'activity.groupid', '=', 'list_group.id')
            ->join('course', 'list_group.body_id', '=', 'course.id')
            ->where('course.term_id', $currentTerm->id)
            ->count();

        $activeStudents = DB::table('group_member')
            ->join('list_group', 'group_member.groupid', '=', 'list_group.id')
            ->join('course', 'list_group.body_id', '=', 'course.id')
            ->where('course.term_id', $currentTerm->id)
            ->distinct('group_member.member_login')
            ->count();

        return [
            'current_term' => $currentTerm->term_name ?? "Kỳ {$currentTerm->id}",
            'total_courses' => $totalCourses,
            'total_groups' => $totalGroups,
            'total_activities' => $totalActivities,
            'active_students' => $activeStudents
        ];
    }

    /**
     * Tình trạng công nợ sinh viên
     */
    private function getDebtStatus()
    {
        $totalDebts = DB::table('student_debts')->count();
        $paidDebts = DB::table('student_debts')->where('status', 'paid')->count();
        $pendingDebts = DB::table('student_debts')->where('status', 'pending')->count();
        $canceledDebts = DB::table('student_debts')->where('status', 'canceled')->count();

        return [
            'labels' => ['Đã thanh toán', 'Chờ thanh toán', 'Đã hủy'],
            'series' => [$paidDebts, $pendingDebts, $canceledDebts],
            'colors' => ['#28a745', '#ffc107', '#dc3545'],
            'total' => $totalDebts
        ];
    }


}
