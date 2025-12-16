<?php

namespace App\Http\Controllers\Admin;

use App\Exports\DanhSachBaoVeExport;
use Carbon\Carbon;
use App\Models\Fu\Room;
use App\Models\Fu\Slot;
use App\Models\Fu\Term;
use App\Models\Fu\User;
use App\Models\Fu\Group;
use App\Models\T7\Grade;
use App\Models\Fu\Subject;
use App\Models\Fu\Activity;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Excel;
use App\Models\Fu\Attendance;
use App\Models\Fu\Department;
use App\Models\T7\GradeGroup;
use App\Models\Fu\GroupMember;
use App\Models\T7\CourseGrade;
use App\Models\GroupAssignment;
use App\Models\T7\CourseResult;
use App\Models\T7\SyllabusPlan;
use App\Models\Fu\ActivityGroup;
use App\Models\T7\GradeSyllabus;
use Illuminate\Support\Facades\DB;
use App\Models\GroupAssignmentSlot;
use App\Http\Controllers\Controller;

class CalendarDemoController extends Controller
{
    /**
     * @var \Maatwebsite\Excel\Excel
     */
    private $excel;

    public function __construct(Excel $excel)
    {
        $this->excel = $excel;
    }

    public function lich_bao_ve(Request $request)
    {
        $term_id = $request->term_id;
        $terms = Term::orderBy('id', 'desc')->get();
        if ($term_id == null || !$terms->contains('id', $term_id)) {
            //nếu ko tìm thấy term => lấy kỳ mới nhất
            $term = $terms->first();
            $term_id = $term->id;
            $startday = $term->startday;
            $endday = $term->endday;
        } else {
            $term = $terms->find($term_id);
            $startday = $term->startday;
            $endday = $term->endday;
        }

        //TODO: add new date for QUYET
        $endday = "2022-03-31";

        $ds_date = [];
        for ($dd = $startday; $dd <= $endday; $dd = Carbon::createFromFormat('Y-m-d', $dd)->addDays(1)->format('Y-m-d')) {
            array_push($ds_date, $dd);
        }

        $start = $request->start;
        if ($start == null || $start < $startday || $start > $endday) {
            $start = now()->format('Y-m-d');
        }

        $end = $request->end;
        if ($end == null || $end < $startday || $end > $endday || $end < $start) {
            $end = now()->addDays(7)->format('Y-m-d');
        }

        $ds_departments = Department::select('id', 'department_name')->get();

        $department_id = $request->department_id;
        $ds_mon = [];
        $result_main = [];

        $course_id = $request->course_id;
        $keyword = $request->keyword;

        $query_mon_hoc = Activity::select(DB::raw("GROUP_CONCAT( DISTINCT groupid SEPARATOR ',' ) AS groups, psubject_code, psubject_name, psubject_id"))
            ->where('day', '>=', $start)
            ->where('day', '<=', $end)
            ->where('course_slot', '>=', '300')
            ->groupBy('psubject_name', 'psubject_code', 'psubject_id');

        $query_main = Activity::where('day', '>=', $start)
            ->where('day', '<=', $end)
            ->where('course_slot', '>=', '300')
            ->orderBy('day')
            ->orderBy('slot');

        if ($department_id != null && $department_id > 0) {
            $query_mon_hoc->where('department_id', '=', $department_id);

            $query_main->where('department_id', '=', $department_id);
        }

        if ($course_id != null && $course_id > 0) {
            $query_main->where('psubject_id', '=', $course_id);
        }

        if ($keyword != null && strlen(trim($keyword)) > 0) {
            $query_main->where('group_name', 'LIKE', "%$keyword%");
        }

        $ds_mon = $query_mon_hoc->get();
        $result_main = $query_main->get();
        $days = [];
        foreach ($result_main as $main_item) {
            $days[$main_item->day][] = $main_item;
            $main_leader = $main_item->group ? $main_item->group->main_leader() : false;
            $main_item->leader = !is_bool($main_leader) ? $main_leader->leader_login : '';
        }


        return view('admin_v1.calendar.lich_bao_ve', [
            'terms' => $terms,
            'ds_date' => $ds_date,
            'start' => $start,
            'end' => $end,
            'result_main' => $result_main,
            'days' => $days,
            'ds_departments' => $ds_departments,
            'ds_mon' => $ds_mon
        ]);
    }

    public function getActivity(Request $request)
    {
        try {
            $activity_id = $request->activity_id;

            $activity = Activity::find($activity_id);
            $ds_slot = Slot::select(['id', 'slot_start'])->get();
            $ds_room = Room::where('is_deleted', 0)->get();

            return $this->res(0, 'Lấy thông tin lịch bảo vệ thành công', ['activity' => $activity, 'ds_slot' => $ds_slot, 'ds_room' => $ds_room]);
        } catch (\Exception $e) {
            //ghi log
            error_log($e);
            return $this->res(2, 'Lấy thông tin lịch bảo vệ thất bại! Vui lòng thử lại hoặc nhấn Ctrl + F5 để tải lại trang');
        }
    }

    public function updateActivity(Request $request)
    {
        //lưu lại dữ liệu
        DB::beginTransaction();

        try {
            $activity_id = $request->activity_id;
            $activity_date = $request->activity_date;
            $activity_slot_id = $request->activity_slot_id ?? 0;
            $activity_room_name_id = $request->activity_room_name_id;

            if ($activity_id <= 0 || $activity_date == null || $activity_slot_id <= 0 || $activity_room_name_id <= 0) {
                return $this->redirectWithStatus('danger', 'Vui lòng nhập đủ thông tin ngày bảo vệ cần thay đổi', url()->previous());
            }

            $activity = Activity::find($activity_id);
            if ($activity == null || $activity->id <= 0) {
                return $this->redirectWithStatus('danger', 'Vui lòng nhập đủ thông tin ngày bảo vệ cần thay đổi', url()->previous());
            }
            $old_date_assignment = $activity->day;
            $old_slot_assignment = $activity->slot;
            $group_id = $activity->groupid;

            $room = Room::where('id', $activity_room_name_id)
                ->where('is_deleted', 0)
                ->first();
            $room_name = "";
            if ($room != null) {
                $room_name = $room->room_name;
            }

            if (is_null($room_name) || empty($room_name)) {
                return $this->redirectWithStatus('danger', 'Vui lòng nhập đủ thông tin ngày bảo vệ cần thay đổi', url()->previous());
            }

            //update activity
            Activity::where('id', $activity_id)
                ->where('done', 0)
                ->update([
                    'day' => $activity_date,
                    'slot' => $activity_slot_id,
                    'room_id' => $activity_room_name_id,
                    'room_name' => $room_name,
                    'lastmodifier_login' => auth()->user()->user_login,
                    'lastmodified_time' => Carbon::now()->format('Y-m-d H:i:s')
                ]);

            //update activity_group
            ActivityGroup::where('activity_id', $activity_id)
                ->update([
                    'groupid' => $group_id
                ]);

            //update group assignment slot
            GroupAssignmentSlot::where('group_id', $group_id)
                ->where('slot', $old_slot_assignment)
                ->where('date_assignment', $old_date_assignment)
                ->update([
                    'slot' => $activity_slot_id,
                    'date_assignment' => $activity_date
                ]);

            DB::commit();

            //send email here

            return $this->redirectWithStatus('success', 'Cập nhật lịch bảo vệ thành công', url()->previous());
        } catch (\Exception $e) {
            DB::rollback();

            //ghi log
            error_log($e);
            return $this->redirectWithStatus('danger', 'Cập nhật lịch bảo vệ thất bại', url()->previous());
        }
    }

    public function export_danh_sach_bao_ve(Request $request)
    {
        try {
            $date_assignment = $request->date;

            //ktra vào ngày thi đã chọn có nhóm thi hay ko? => group_assignment_slot
            $ds_group_assignment_by_date = GroupAssignmentSlot::select(DB::raw("GROUP_CONCAT( alias SEPARATOR ',' ) AS group_alias, group_id"))
                ->where('date_assignment', '=', $date_assignment)
                ->groupBy('group_id')
                ->get();

            if ($ds_group_assignment_by_date == null || count($ds_group_assignment_by_date) <= 0) {
                return $this->redirectWithStatus('danger', 'Không tìm thấy danh sách thi ngày ' . $date_assignment, url()->previous());
            }

            $ds_bao_ve = [];

            $ds_activity_by_date =  Activity::select(DB::raw("GROUP_CONCAT( leader_login SEPARATOR ',' ) AS leader_login,
                GROUP_CONCAT( leader_login2 SEPARATOR ',' ) AS leader_login2,
                groupid"))
                ->where('day', '=', $date_assignment)
                ->groupBy('groupid')
                ->get();

            foreach ($ds_activity_by_date as $item) {
                if (!$ds_group_assignment_by_date->contains('group_id', $item->groupid)) {
                    $temp = [
                        'error' => 0,
                        'message' => "Không thể xuất file excel. Lớp không có lịch vào ngày được chọn",
                        'group' => Group::find($item->groupid),
                        'date_assignment' => $date_assignment,
                        'members' => [],
                    ];
                    array_push($ds_bao_ve, $temp);
                }
            }

            foreach ($ds_group_assignment_by_date as $item) {
                $group_id = $item['group_id'];
                $ds_alias = $item['group_alias'];
                $array_alias = explode(",", $ds_alias);
                $group = Group::find($group_id);

                $current_activity = Activity::select('slot', 'day', 'is_online', 'room_name', 'url_room_online', 'psubject_name', 'psubject_code')
                    ->with('slotDetail:id,slot_start,slot_end')
                    ->where('groupid', '=', $group_id)
                    ->where('day', '=', $date_assignment)
                    ->get();
                if ($current_activity == null || count($current_activity) > 1) {
                    $temp = [
                        'error' => 0,
                        'message' => "Không thể xuất file excel. Tìm thấy nhiều hơn 3 buổi bảo vệ của lớp",
                        'group' => $group,
                        'date_assignment' => $date_assignment,
                        'members' => [],
                    ];
                    array_push($ds_bao_ve, $temp);
                    continue;
                }

                $total_member = GroupMember::where('groupid', $group_id)->count();
                $number_of_student_split_group = GroupAssignment::where('group_id', '=', $group_id)->where('alias', '>', 0)->count();
                if ($total_member !== $number_of_student_split_group) {
                    $temp = [
                        'error' => 0,
                        'message' => "Không thể xuất file excel. Giảng viên chưa phân nhóm tất cả sinh viên bảo vệ",
                        'group' => $group,
                        'date_assignment' => $date_assignment,
                        'members' => [],
                    ];
                    array_push($ds_bao_ve, $temp);
                    continue;
                }

                //lấy % phải đi học theo khung chương trình
                $result_grade_syllabus = GradeSyllabus::where('subject_code', $group->psubject_code)->first();
                if ($result_grade_syllabus == null || $result_grade_syllabus->id <= 0) {
                    $temp = [
                        'error' => 0,
                        'message' => "Không thể xuất file excel. Không tìm thấy khung chương trình của môn cần export danh sách thi",
                        'group' => $group,
                        'date_assignment' => $date_assignment,
                        'members' => [],
                    ];
                    array_push($ds_bao_ve, $temp);
                    continue;
                }
                $syllabus_attendance_cutoff = $result_grade_syllabus->attendance_cutoff;

                //lấy tất cả student trong 1 lớp
                // $members = GroupMember::leftJoin('group_assignment', function ($join) {
                //     $join->on('group_member.groupid', '=', 'group_assignment.group_id');
                //     $join->on('group_member.member_login', '=', 'group_assignment.student_login');
                // })
                //     ->where('groupid', $group_id)
                //     ->whereIn('group_assignment.alias', $array_alias)
                //     ->orderBy('member_login')
                //     ->get();
                $members = GroupMember::leftJoin('group_graduate', function ($join) {
                    $join->on('group_member.groupid', '=', 'group_graduate.group_id');
                    $join->on('group_member.member_login', '=', 'group_graduate.student_login');
                })
                    ->where('groupid', $group_id)
                    ->whereIn('group_graduate.alias', $array_alias)
                    ->orderBy('member_login')
                    ->get();
                    
                /**
                 * ktra có phải là môn tiếng anh hay ko?
                 *  + phần trăm đi học
                 *  + điểm thành phần
                 */
                if ($group->psubject_code != null && (Str::contains(Str::upper($group->psubject_code), 'ENT') || Str::contains(Str::upper($group->psubject_code), 'ETO') || Str::contains(Str::upper($group->psubject_code), 'EHO'))) {
                    //môn tiếng anh
                    $ds_syllabus_attendance = SyllabusPlan::select('course_session')
                        ->leftJoin('session_type', 'session_type.id', '=', 't7_syllabus_plan.session_type')
                        ->where('syllabus_id', $group->syllabus_id)
                        ->where('session_type.is_exam', 0)
                        ->pluck('course_session');

                    foreach ($members as $member) {
                        $is_danger = false;
                        $danger_reason = "";
                        $absent = 0;

                        /**
                         * 1. ktra số buổi sinh viên được điểm danh bởi giảng viên
                         */
                        $ds_activities = Activity::where('groupid', $group_id)
                            ->leftJoin('session_type', 'session_type.id', '=', 'activity.session_type')
                            ->whereIn('activity.course_slot', $ds_syllabus_attendance)
                            ->where('session_type.is_exam', 0)
                            ->orderBy('activity.day')
                            ->pluck('activity.day');

                        $result_attendance = Attendance::where('user_login', $member->member_login)
                            ->where('groupid', $group_id)
                            ->whereIn('day', $ds_activities)
                            ->get();

                        foreach ($result_attendance as $attendance) {
                            if ($attendance->val === 0) {
                                $absent += 1;
                            }
                        }

                        $total_remote = count($ds_syllabus_attendance);
                        $absent_percent = $total_remote > 0 ? round(($absent * 100) / $total_remote) : 0;
                        if ($absent_percent > 100 - $syllabus_attendance_cutoff) {
                            //cấm thi
                            $is_danger = true;
                            $danger_reason = "Không đủ phần trăm đi học";
                        }

                        /**
                         * 2. ktra điểm thành phần
                         */
                        if (!$is_danger) {
                            //lấy nhóm đầu điểm thành phần
                            $result_grade_group = GradeGroup::select(['id', 'grade_group_name', 'weight', 'minimum_required'])
                                ->where('syllabus_id', '=', $group->syllabus_id)
                                ->pluck('id');

                            //lấy tất cả các đầu điểm thành phần theo nhóm đầu điểm
                            $result_grade_group_detail = Grade::select(['id', 'minimum_required', 'grade_name'])
                                ->where('is_final_exam', '=', 0) //trừ môn được đào tạo đánh dấu là kết thúc
                                ->whereIn('t7_grade.grade_group_id', $result_grade_group)
                                ->orderBy('t7_grade.id')
                                ->get();

                            //lấy tất cả điểm sinh viên đạt được
                            $result_course_grade = CourseGrade::where('groupid', $group_id)
                                ->where('login', $member->member_login)
                                ->orderBy('t7_course_grade.grade_id')
                                ->pluck('val', 'grade_id');

                            //ktra điểm sinh viên đạt được vs điểm thành phần
                            foreach ($result_grade_group_detail as $item) {
                                if (isset($result_course_grade[$item->id])) {
                                    if ((int) $item->minimum_required > (int) $result_course_grade[$item->id]) {
                                        $is_danger = true;
                                        $danger_reason = "Không đạt điểm thành phần " . $item->grade_name;
                                        break;
                                    }
                                } else {
                                    $is_danger = true;
                                    $danger_reason = "Không đạt điểm thành phần " . $item->grade_name;
                                    break;
                                }
                            }
                        }

                        //lấy các thông tin sinh viên cần hiển thị
                        $member->group_name = $group->group_name;
                        $member->user = User::where('user_login', $member->member_login)->first();
                        $member->fullname = $member->user->fullname();
                        $member->user_code = $member->user->user_code;
                        $member->is_danger = $is_danger;
                        $member->danger_reason = $danger_reason;

                        //lấy 2 đầu điểm Document & Presentation
                        $result_grades = Grade::where('syllabus_id', $group->syllabus_id)
                            ->whereIn('t7_grade.grade_name', ['Document', 'Presentation'])
                            ->orderBy('t7_grade.id')
                            ->pluck('grade_name', 'id');

                        $result_course_grade = CourseGrade::where('groupid', $group_id)
                            ->where('login', $member->member_login)
                            ->orderBy('t7_course_grade.grade_id')
                            ->pluck('val', 'grade_id');

                        $ds_grades = [];
                        foreach ($result_grades as $key => $value) {
                            $ds_grades[$value] = isset($result_course_grade[$key]) ? $result_course_grade[$key] : null;
                        }

                        $member->grade_document = isset($ds_grades['Document']) ? $ds_grades['Document'] : null;
                        $member->grade_presentation = isset($ds_grades['Presentation']) ? $ds_grades['Presentation'] : null;
                    }

                    $temp = [
                        'error' => 1,
                        'message' => "OK",
                        'group' => $group,
                        'date_assignment' => $date_assignment,
                        'current_activity' => $current_activity,
                        'members' => $members->sortBy('alias')->values()->all(),
                    ];
                    array_push($ds_bao_ve, $temp);
                } else {
                    $result_subject_type = Subject::select(['subject_type'])
                        ->where('subject_code', $group->psubject_code)
                        ->first();

                    /**
                     * ktra có phải là môn online hay ko?
                     *
                     * môn bình thường
                     *  + phần trăm đi học
                     *
                     * môn online:
                     *  + phần trăm đi học => chỉ tính buổi remote
                     *  + điểm thành phần
                     */
                    if ($result_subject_type == null || $result_subject_type->subject_type != 'Online') {
                        //môn bình thường
                        //ktra số buổi sinh viên được điểm danh bởi giảng viên
                        foreach ($members as $member) {
                            $is_danger = false;
                            $danger_reason = "";
                            $absent = 0;

                            $ds_activities = Activity::where('groupid', $group_id)
                                ->where('course_slot', '<', '')
                                ->orderBy('course_slot')
                                ->pluck('day');

                            $result_attendance = Attendance::where('user_login', $member->member_login)
                                ->where('groupid', $group_id)
                                ->whereIn('day', $ds_activities)
                                ->get();

                            foreach ($result_attendance as $attendance) {
                                if ($attendance->val === 0) {
                                    $absent += 1;
                                }
                            }

                            $course_result = CourseResult::where('student_login', $member->member_login)->where('groupid', $group_id)->first();
                            $absent_percent = isset($course_result->total_session) ? round(($absent * 100) / $course_result->total_session) : 0;
                            if ($absent_percent > 100 - $syllabus_attendance_cutoff) {
                                //cấm thi
                                $is_danger = true;
                                $danger_reason = "Không đủ phần trăm đi học ";
                            }

                            //lấy các thông tin sinh viên cần hiển thị
                            $member->group_name = $group->group_name;
                            $member->user = User::where('user_login', $member->member_login)->first();
                            $member->fullname = $member->user->fullname();
                            $member->user_code = $member->user->user_code;
                            $member->is_danger = $is_danger;
                            $member->danger_reason = $danger_reason;

                            //lấy 2 đầu điểm Document & Presentation
                            $result_grades = Grade::where('syllabus_id', $group->syllabus_id)
                                ->whereIn('t7_grade.grade_name', ['Document', 'Presentation'])
                                ->orderBy('t7_grade.id')
                                ->pluck('grade_name', 'id');

                            $result_course_grade = CourseGrade::where('groupid', $group_id)
                                ->where('login', $member->member_login)
                                ->orderBy('t7_course_grade.grade_id')
                                ->pluck('val', 'grade_id');

                            $ds_grades = [];
                            foreach ($result_grades as $key => $value) {
                                $ds_grades[$value] = isset($result_course_grade[$key]) ? $result_course_grade[$key] : null;
                            }

                            $member->grade_document = isset($ds_grades['Document']) ? $ds_grades['Document'] : null;
                            $member->grade_presentation = isset($ds_grades['Presentation']) ? $ds_grades['Presentation'] : null;
                        }

                        $temp = [
                            'error' => 1,
                            'message' => "OK",
                            'group' => $group,
                            'date_assignment' => $date_assignment,
                            'current_activity' => $current_activity,
                            'members' => $members->sortBy('alias')->values()->all(),
                        ];
                        array_push($ds_bao_ve, $temp);
                    } else {
                        //môn online
                        $ds_syllabus_attendance = SyllabusPlan::select('course_session')
                            ->leftJoin('session_type', 'session_type.id', '=', 't7_syllabus_plan.session_type')
                            ->where('t7_syllabus_plan.syllabus_id', $group->syllabus_id)
                            ->where('session_type.is_exam', 0)
                            ->pluck('course_session');

                        foreach ($members as $member) {
                            $is_danger = false;
                            $danger_reason = "";
                            $absent = 0;

                            /**
                             * 1. ktra số buổi sinh viên được điểm danh bởi giảng viên
                             */
                            $ds_activities = Activity::where('groupid', $group_id)
                                ->leftJoin('session_type', 'session_type.id', '=', 'activity.session_type')
                                ->where('session_type.is_exam', 0)
                                ->whereIn('activity.course_slot', $ds_syllabus_attendance)
                                ->orderBy('activity.day')
                                ->pluck('activity.day');

                            $result_attendance = Attendance::where('user_login', $member->member_login)
                                ->where('groupid', $group_id)
                                ->whereIn('day', $ds_activities)
                                ->get();

                            foreach ($result_attendance as $attendance) {
                                if ($attendance->val === 0) {
                                    $absent += 1;
                                }
                            }

                            $total_remote = count($ds_syllabus_attendance);
                            $absent_percent = $total_remote > 0 ? round(($absent * 100) / $total_remote) : 0;
                            if ($absent_percent > 100 - $syllabus_attendance_cutoff) {
                                //cấm thi
                                $is_danger = true;
                                $danger_reason = "Không đủ phần trăm đi học";
                            }

                            /**
                             * 2. ktra điểm thành phần
                             */
                            if (!$is_danger) {
                                //lấy nhóm đầu điểm thành phần
                                $result_grade_group = GradeGroup::select(['id', 'grade_group_name', 'weight', 'minimum_required'])
                                    ->where('syllabus_id', '=', $group->syllabus_id)
                                    ->pluck('id');

                                //lấy tất cả các đầu điểm thành phần theo nhóm đầu điểm
                                $result_grade_group_detail = Grade::select(['id', 'minimum_required', 'grade_name'])
                                    ->where('is_final_exam', '=', 0) //trừ môn được đào tạo đánh dấu là kết thúc
                                    ->whereIn('t7_grade.grade_group_id', $result_grade_group)
                                    ->orderBy('t7_grade.id')
                                    ->get();

                                //lấy tất cả điểm sinh viên đạt được
                                $result_course_grade = CourseGrade::where('groupid', $group_id)
                                    ->where('login', $member->member_login)
                                    ->orderBy('t7_course_grade.grade_id')
                                    ->pluck('val', 'grade_id');

                                //ktra điểm sinh viên đạt được vs điểm thành phần
                                foreach ($result_grade_group_detail as $item) {
                                    if (isset($result_course_grade[$item->id])) {
                                        if ((int) $item->minimum_required > (int) $result_course_grade[$item->id]) {
                                            $is_danger = true;
                                            $danger_reason = "Không đạt điểm thành phần " . $item->grade_name;
                                            break;
                                        }
                                    } else {
                                        $is_danger = true;
                                        $danger_reason = "Không đạt điểm thành phần " . $item->grade_name;
                                        break;
                                    }
                                }
                            }

                            //lấy các thông tin sinh viên cần hiển thị
                            $member->group_name = $group->group_name;
                            $member->user = User::where('user_login', $member->member_login)->first();
                            $member->fullname = $member->user->fullname();
                            $member->user_code = $member->user->user_code;
                            $member->is_danger = $is_danger;
                            $member->danger_reason = $danger_reason;

                            //lấy 2 đầu điểm Document & Presentation
                            $result_grades = Grade::where('syllabus_id', $group->syllabus_id)
                                ->whereIn('t7_grade.grade_name', ['Document', 'Presentation'])
                                ->orderBy('t7_grade.id')
                                ->pluck('grade_name', 'id');

                            $result_course_grade = CourseGrade::where('groupid', $group_id)
                                ->where('login', $member->member_login)
                                ->orderBy('t7_course_grade.grade_id')
                                ->pluck('val', 'grade_id');

                            $ds_grades = [];
                            foreach ($result_grades as $key => $value) {
                                $ds_grades[$value] = isset($result_course_grade[$key]) ? $result_course_grade[$key] : null;
                            }

                            $member->grade_document = isset($ds_grades['Document']) ? $ds_grades['Document'] : null;
                            $member->grade_presentation = isset($ds_grades['Presentation']) ? $ds_grades['Presentation'] : null;
                        }

                        $temp = [
                            'error' => 1,
                            'message' => "OK",
                            'group' => $group,
                            'date_assignment' => $date_assignment,
                            'current_activity' => $current_activity,
                            'members' => $members->sortBy('alias')->values()->all(),
                        ];
                        array_push($ds_bao_ve, $temp);
                    }
                }
            }

            $file_name = now()->format('d_m_y_h_i_s_') . 'danh_sach_bao_ve_ngay_' . ($date_assignment) . '.xls';
            return $this->excel->download(new DanhSachBaoVeExport($ds_bao_ve), $file_name);
        } catch (\Exception $e) {
            //ghi log
            error_log($e);
            return $this->redirectWithStatus('danger', 'Server đang bị lỗi. Vui lòng thử lại hoặc nhấn Ctrl + F5 để tải lại trang!', url()->previous());
        }
    }
}
