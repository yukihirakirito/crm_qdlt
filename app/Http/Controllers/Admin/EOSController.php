<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Fu\Slot;
use App\Models\Fu\Term;
use App\Models\Fu\User;
use App\Models\Fu\Block;
use App\Models\Fu\Group;
use App\Models\GroupEOS;
use App\Models\Fu\Course;
use App\Models\Fu\Subject;
use App\Models\Fu\Activity;
use Illuminate\Http\Request;
use App\Models\Fu\Department;
use App\Models\Fu\GroupMember;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LichThiEOSMutipleExport;
use App\Exports\DanhSachThiEOSTheoMonExport;
use App\Exports\DanhSachThiEOSTheoBoMonMultipleExport;
use App\Http\DataTables\GroupEosDataTable;
use App\Repositories\Admin\EosRepository;
use Box\Spout\Reader\Common\Creator\ReaderEntityFactory;
use Illuminate\Support\Str;

class EOSController extends Controller
{
    /**
     * @var EosRepository
     */
    var $eosRepository;

    public function __construct(EosRepository $eosRepository)
    {
        $this->eosRepository = $eosRepository;
    }

    public function export_danh_sach_thi_new(Request $request)
    {
        return $this->eosRepository->exportListStudentExam($request);
    }

    public function export_danh_sach_giam_thi(Request $request)
    {
        return $this->eosRepository->exportDanhSachGiamThi($request);
    }

    public function process_export_danh_sach_giam_thi(Request $request)
    {
        return $this->eosRepository->processExportDanhSachGiamThi($request);
    }

    public function xep_giam_thi(Request $request)
    {
        return $this->eosRepository->XepGiamThi($request);
    }

    public function process_import_xep_giam_thi(Request $request)
    {
        return $this->eosRepository->processImportXepGiamThi($request);
    }

    public function export_danh_sach_sinh_vien_eos(Request $request)
    {
        $terms = [];
        $blocks = [];
        $ds_bo_mon = Department::select('id', 'department_name', 'dean')->get();
        $ds_lop = [];
        $ds_mon = [];

        //lấy tất cả kỳ học
        $terms = Term::orderBy('id', 'desc')->get();

        $term_id = $request->term_id;
        if ($term_id != null && $term = Term::where('id', $term_id)->first() != null) {
            $blocks = Block::where('term_id', $term_id)->get();
            $block_id = $request->block_id;
            $block_search = null;
            if ($block_id) {
                $block_search = $blocks->where('id', $block_id)->first();
            }

            $department_id = $request->department_id;
            if ($department_id != null && $department_id > 0) {
                $subject = Subject::where('department_id', $department_id)->get();

                //lấy tất cả môn học online
                $listSubjectOnline = Subject::getListSubjectOnline(true);
                $ds_mon = Course::when($department_id, function ($query) use ($subject) {
                    $list_online_subject_id = $subject->pluck('id'); 
                    
                    $query->whereIn('subject_id', $list_online_subject_id);
                })
                ->whereIn('psubject_code', $listSubjectOnline)
                ->orderBy('psubject_code')->where('term_id', $term_id)->get();

                $course_id = $request->course_id;
                if ($course_id != null && $course_id > 0) {
                    $course_search = $ds_mon->where('id', $course_id)->pluck('id');

                    $ds_lop = Group::whereIn('body_id', $course_search)->where('list_group.is_virtual', 0)
                        ->where('pterm_id', $term_id)
                        ->when($block_search, function ($query) use ($block_search) {
                            $query->where('end_date', '>=', $block_search->start_day)->where('end_date', '<=', $block_search->end_day);
                        })
                        ->whereIn('psubject_code', $listSubjectOnline)
                        ->where('type', 1)
                        ->where('is_virtual', 0)
                        ->where(function ($q) {
                            $q->where('list_group.group_name', 'not like', "TL_%")
                                ->whereRaw('LENGTH(list_group.group_name) < 20');
                        })
                        ->orderBy('id', 'desc')
                        ->get();
                }
            }

            /*
            $department_id = $request->department_id;
            if ($department_id != null && $department_id > 0) {
                //lấy tất cả môn học online
                $listSubjectOnline = Subject::getListSubjectOnline(true);

                //=> ko lấy những môn mà đào tạo chưa xếp lịch buổi 300?
                $ds_mon = Activity::select(
                    'psubject_name',
                    'psubject_code',
                    'psubject_id'
                )
                    ->where('day', '>=', $term->startday)
                    ->where('day', '<=', $term->endday)
                    ->where('department_id', '=', $department_id)
                    ->where('course_slot', '>=', '150')
                    ->whereIn('psubject_code', $listSubjectOnline)
                    ->groupBy('psubject_name', 'psubject_code', 'psubject_id')
                    ->get();

                $psubject_id = $request->psubject_id;
                if ($psubject_id != null && $psubject_id > 0) {
                    //=> ko lấy những lớp mà đào tạo chưa xếp lịch buổi 300?
                    $ds_lop = Activity::select(
                        'groupid',
                        'group_name',
                        'psubject_id',
                        'psubject_code',
                        'psubject_name'
                    )
                        ->where('psubject_id', '=', $psubject_id)
                        ->where('day', '>=', $startday)
                        ->where('day', '<=', $endday)
                        ->where('department_id', '=', $department_id)
                        ->where('course_slot', '>=', '150')
                        ->whereIn('psubject_code', $listSubjectOnline)
                        ->groupBy('groupid', 'group_name', 'psubject_id', 'psubject_code', 'psubject_name')
                        ->get();
                }
            }
            */
        }

        return view('admin_v1.eos.export_danh_sach_sinh_vien_eos', [
            'terms' => $terms,
            'blocks' => $blocks,
            'ds_bo_mon' => $ds_bo_mon,
            'ds_mon' => $ds_mon,
            'ds_lop' => $ds_lop,
        ]);
    }

    public function process_export_danh_sach_sinh_vien_eos(Request $request)
    {
        try {
            ini_set('memory_limit', '-1');
            set_time_limit(0);
            \Debugbar::disable();

            $term_id = $request->term_id;
            $department_id = $request->department_id;
            $course_id = $request->course_id;
            $group_id = $request->group_id;

            if ($term_id == null || $term_id <= 0 ||
                $department_id == null || $department_id <= 0 ||
                $course_id == null || $course_id <= 0) {
                return $this->redirectWithStatus('danger', 'Vui lòng chọn môn hoặc lớp môn cần in danh sách sinh viên thi EOS!', url()->previous());
            }

            $term = Term::where('id', $term_id)->first();
            if ($term == null) {
                return $this->redirectWithStatus('danger', 'Không tìm thấy kỳ cần in danh sách sinh viên thi EOS! Vui lòng thử lại!', url()->previous());
            }

            //lấy tất cả môn học online
            $listSubjectOnline = Subject::getListSubjectOnline(true);

            $blocks = Block::where('term_id', $term_id)->get();
            $block_id = $request->block_id;
            $block_search = null;
            if ($block_id) {
                $block_search = $blocks->where('id', $block_id)->first();
            }

            $subject = Subject::where('department_id', $department_id)->get();

            //lấy tất cả môn học online
            $listSubjectOnline = Subject::getListSubjectOnline(true);
            if ($group_id != null || $group_id > 0) {
                $ds_members_total = [];

                //export theo lớp môn
                $group = Group::where('id', $group_id)->first();
                if ($group == null) {
                    return $this->redirectWithStatus('danger', 'Không tìm thấy lớp môn thi EOS. Vui lòng thử lại!', url()->previous());
                }

                //kiểm tra xem lớp môn đó có buổi thi hay ko?
                $lop_mon_info = Activity::select('groupid', 'psubject_code', 'psubject_name', 'leader_login')
                    ->leftJoin('session_type', 'session_type.id', '=', 'activity.session_type')
                    ->where('session_type.is_exam', 1)
                    ->where('day', '>=', $term->startday)
                    ->where('day', '<=', $term->endday)
                    // ->where('department_id', '=', $department_id)
                    ->whereIn('psubject_code', $listSubjectOnline)
                    ->where('course_id', '=', $course_id)
                    ->where('groupid', '=', $group_id)
                    ->first();

                //lấy thông tin của môn
                if ($lop_mon_info == null) {
                    return $this->redirectWithStatus('danger', 'Không tìm thấy buổi thi của lớp môn thi EOS. Vui lòng kiểm tra lịch của đào tạo!', url()->previous());
                }

                // $members = GroupMember::where('groupid', $group_id)->orderBy('member_login')->get();
                $members = GroupMember::leftJoin('group_eos', function ($join) {
                    $join->on('group_member.groupid', '=', 'group_eos.group_id');
                    $join->on('group_member.member_login', '=', 'group_eos.student_login');
                })
                    ->join('user', 'user.user_login', 'group_member.member_login')
                    ->where('groupid', $group_id)
                    ->orderBy('groupid')
                    ->orderBy('user.user_code')
                    // ->orderBy('user.user_login')
                    // ->orderBy('date_eos')
                    ->get();

                if ($members == null || count($members) <= 0) {
                    return $this->redirectWithStatus('danger', 'Không tìm thấy sinh viên trong lớp. Vui lòng thử lại!', url()->previous());
                }

                foreach ($members as $key => $member) {
                    //lấy các thông tin sinh viên cần hiển thị
                    $member->group_name = $group->group_name;
                    $member->user = User::where('user_login', $member->member_login)->first();
                    $member->fullname = $member->user->fullname();
                    $member->user_code = $member->user->user_code;

                    // lấy ngày thi eos của sinh viên
                    if ($member->date_eos != null && $member->slot_eos != null) {
                        $slot_detail = Slot::where('id', $member->slot_eos)->first();
                        $member->slot_detail = $slot_detail;
                    }

                    //thêm sinh viên đủ điều kiện thi vào ds tổng
                    array_push($ds_members_total, $member);
                }

                $excel_info = [
                    'group_name' => $group->group_name,
                    'bo_mon_info' => $lop_mon_info,
                ];

                $file_name = now()->format('d_m_y_h_i_s_') . 'xep_lich_thi_eos_' . ($group->group_name) . '.xlsx';
                $export = new DanhSachThiEOSTheoMonExport($ds_members_total, $excel_info);
                return Excel::download($export, $file_name);
            } else {
                $ds_members_total = [];
                $ds_error = [];

                //export theo bộ môn
                $ds_mon = Course::when($department_id, function ($query) use ($subject) {
                    $query->whereIn('subject_id', $subject->pluck('id'));
                })
                    ->whereIn('psubject_code', $listSubjectOnline)
                    ->orderBy('psubject_code')->where('term_id', $term_id)->get();

                if ($course_id) {
                    $course_search = $ds_mon->where('id', $course_id)->pluck('id');
                } else {
                    $course_search = $ds_mon->pluck('id');
                }

                $ds_lop = Group::whereIn('body_id', $course_search)->where('list_group.is_virtual', 0)
                    ->where('pterm_id', $term_id)
                    ->when($block_search, function ($query) use ($block_search) {
                        $query->where('end_date', '>=', $block_search->start_day)->where('end_date', '<=', $block_search->end_day);
                    })
                    ->whereIn('psubject_code', $listSubjectOnline)
                    ->where('type', 1)
                    ->where(function ($q) {
                        $q->where('list_group.group_name', 'not like', "TL_%")
                            ->whereRaw('LENGTH(list_group.group_name) < 20');
                    })
                    ->orderBy('id', 'desc')
                    ->get();

                foreach ($ds_lop as $item) {
                    $group_id = $item->id;
                    $group = Group::where('id', $group_id)->first();
                    if ($group == null || $group->id <= 0) {
                        $ds_error[] = [
                            'group_name' => $group->group_name,
                            'reason' => 'Không tìm thấy lớp cần in danh sách sinh viên thi EOS'
                        ];
                        continue;
                    }

                    //kiểm tra xem lớp môn đó có buổi thi hay ko?
                    $lop_mon_info = Activity::select('groupid', 'psubject_code', 'psubject_name', 'leader_login')
                        ->leftJoin('session_type', 'session_type.id', '=', 'activity.session_type')
                        ->where('session_type.is_exam', 1)
                        ->where('day', '>=', $term->startday)
                        ->where('day', '<=', $term->endday)
                        // ->where('department_id', '=', $department_id)
                        ->whereIn('psubject_code', $listSubjectOnline)
                        ->where('course_id', '=', $course_id)
                        ->where('groupid', '=', $group_id)
                        ->first();

                    //lấy thông tin của môn
                    if ($lop_mon_info == null) {
                        $ds_error[] = [
                            'group_name' => $group->group_name,
                            'reason' => 'Không tìm thấy buổi thi'
                        ];
                        continue;
                    }

                    // $members = GroupMember::where('groupid', $group_id)->orderBy('member_login')->get();
                    $members = GroupMember::leftJoin('group_eos', function ($join) {
                        $join->on('group_member.groupid', '=', 'group_eos.group_id');
                        $join->on('group_member.member_login', '=', 'group_eos.student_login');
                    })
                        ->join('user', 'user.user_login', 'group_member.member_login')
                        ->where('groupid', $group_id)
                        ->orderBy('groupid')
                        ->orderBy('user.user_code')
                        // ->orderBy('user.user_login')
                        // ->orderBy('date_eos')
                        ->get();

                    if ($members == null || count($members) <= 0) {
                        $ds_error[] = [
                            'group_name' => $group->group_name,
                            'reason' => 'Không tìm thấy sinh viên trong lớp'
                        ];
                        continue;
                    }

                    foreach ($members as $key => $member) {
                        //lấy các thông tin sinh viên cần hiển thị
                        $member->group_name = $group->group_name;
                        $member->user = User::where('user_login', $member->member_login)->first();
                        $member->fullname = $member->user->fullname();
                        $member->user_code = $member->user->user_code;

                        // lấy ngày thi eos của sinh viên
                        if ($member->date_eos != null && $member->slot_eos != null) {
                            $slot_detail = Slot::where('id', $member->slot_eos)->first();
                            $member->slot_detail = $slot_detail;
                        }

                        //thêm sinh viên đủ điều kiện thi vào ds tổng
                        array_push($ds_members_total, $member);
                    }
                }

                $ds_lop_eos[] = [
                    'is_error' => false,
                    'group_name' => $ds_lop[0]->psubject_code,
                    'ds_members_total' => $ds_members_total,
                ];

                if ($ds_error != null && count($ds_error) > 0) {
                    $item = [
                        'is_error' => true,
                        'ds_error' => $ds_error,
                    ];

                    //thêm lớp bị lỗi lên đầu file excel
                    array_unshift($ds_lop_eos, $item);
                }

                $excel_info = [
                    'bo_mon_info' => $lop_mon_info
                ];
                $file_name = now()->format('d_m_y_h_i_s_') . 'xep_lich_thi_eos_' . ($ds_lop[0]->psubject_code) . '.xlsx';
                $export = new DanhSachThiEOSTheoBoMonMultipleExport($ds_lop_eos, $excel_info);
                return Excel::download($export, $file_name);
            }
        } catch (\Throwable $th) {
            Log::error("---------dont------------");
            Log::error("---------err start process_export_danh_sach_sinh_vien_eos)" . " ------------");
            Log::error($th);
            Log::error("---------err end process_export_danh_sach_sinh_vien_eos ------------");
            return $this->redirectWithStatus('danger', 'Có lỗi xảy ra. Không thể export file excel!');
        }
    }

    public function xep_lich_thi_eos(Request $request)
    {
        //lấy tất cả kỳ học
        // $terms = Term::where('is_locked', 0)->orderBy('id', 'desc')->get();
        $terms = Term::orderBy('id', 'desc')->get();

        return view('admin_v1.eos.xep_lich_thi_eos', [
            'terms' => $terms,
        ]);
    }

    public function process_import_xep_lich_thi_eos(Request $request)
    {
        try {
            ini_set('memory_limit', '-1');
            set_time_limit(0);
            \Debugbar::disable();

            $user_login = auth()->user()->user_login;

            $term_id = $request->term_id;
            //lấy tất cả kỳ học
            $term = Term::where('id', $term_id)->first();
            if ($term == null || $term->id <= 0) {
                return $this->redirectWithStatus('danger', 'Không tìm thấy kỳ cần xếp lịch thi EOS! Vui lòng thử lại!', url()->previous());
            }

            $ds_slots = Slot::select('slot_id')->where('lock', 0)->orderBy('slot_id')->get();

            $tempFile = $request->file('file');
            $reader = ReaderEntityFactory::createXLSXReader();
            $reader->open($tempFile);

            $report = [];
            $result = [];
            $lop_infos = [];
            $groups = [];
            $groupMembers = [];
            $groupActivities = [];
            //lấy tất cả môn học online
            $listSubjectOnline = Subject::getListSubjectOnline(true);

            foreach ($reader->getSheetIterator() as $sheet) {
                foreach ($sheet->getRowIterator() as $i => $row) {
                    if ($i <= 1)
                        continue;

                    $item = $row->toArray();

                    $day_import = $item[9];
                    $user_code_import = $item[1];

                    //lấy thông tin lớp học
                    $psubject_code = $item[4];
                    $group_name = $item[5];

                    if ($group_name == null || $psubject_code == null) {
                        $report[] = "Dòng " . ($i - 1) . " - Lớp cần import không chính xác. Vui lòng export lại lịch thi EOS!";
                        break;
                    }
                    
                    if (!isset($lop_infos[$psubject_code . '-' . $group_name])) {
                        $lop_infos[$psubject_code . '-' . $group_name] = Activity::select(DB::raw("GROUP_CONCAT( DISTINCT leader_login SEPARATOR ', ' ) AS leader_login, groupid, group_name, psubject_code"))
                            // ->where('department_id', '=', $department_id)
                            ->leftJoin('session_type', 'activity.session_type', '=', 'session_type.id')
                            ->where('day', '>=', $term->startday)
                            ->where('day', '<=', $term->endday)
                            ->where('session_type.is_exam', 1)
                            ->whereIn('psubject_code', $listSubjectOnline)
                            ->where('group_name', '=', $group_name)
                            ->where('psubject_code', '=', $psubject_code)
                            ->groupBy('groupid', 'psubject_name', 'psubject_code', 'psubject_id', 'group_name')
                            ->first();
                    }

                    $lop_info = $lop_infos[$psubject_code . '-' . $group_name];
                    if ($lop_info == null || $lop_info->groupid <= 0) {
                        $report[] = "Dòng " . ($i - 1) . " - Không tìm thấy lớp thuộc kỳ đã chọn. Vui lòng kiểm tra lại!";
                        break;
                    }

                    // $group_id = $lop_info['groupid'];
                    $group_id = $lop_info->groupid;
                    if (!isset($groups[$group_id])) {
                        $groups[$group_id] = Group::find($group_id);
                    }

                    $group = $groups[$group_id];
                    if ($group == null || $group->id <= 0) {
                        $report[] = "Dòng " . ($i - 1) . " - Không tìm thấy lớp thuộc kỳ đã chọn. Vui lòng kiểm tra lại!";
                        break;
                    }

                    $psubject_name = $group->psubject_name;
                    if (!isset($groupMembers[$group_id])) {
                        $groupMembers[$group_id] = GroupMember::where('groupid', $group_id)->orderBy('member_login')->get();
                    }

                    $ds_member_origin = $groupMembers[$group_id];
                    if ($ds_member_origin == null || count($ds_member_origin) <= 0) {
                        $report[] = "Dòng " . ($i - 1) . " - Không tìm thấy danh sách sinh viên trong lớp thuộc kỳ đã chọn. Vui lòng kiểm tra lại!";
                        break;
                    }

                    if (!isset($groupActivities[$group->id])) {
                        $groupActivities[$group->id] = Activity::query()
                            ->leftJoin('session_type', 'session_type.id', '=', 'activity.session_type')
                            ->where('activity.groupid', '=', $group->id)
                            ->where('session_type.is_exam', 1)
                            ->first();
                    }

                    $activity_info = $groupActivities[$group->id];

                    /**
                     * ktra phòng thi
                     */
                    // $room_name_import = $item[6];
                    // if ($room_name_import == null || empty($room_name_import)) {
                    //     $report[] = "Dòng " . ($i - 1) . " - Phòng thi không được để trống";
                    //     continue;
                    // }

                    /**
                     * ktra slot thi
                     */
                    $courseNum = $item[6];
                    if ($courseNum == null || empty($courseNum)) {
                        $report[] = "Dòng " . ($i - 1) . " - Ca thi không được để trống";
                        continue;
                    }

                    if ($courseNum > 3 || $courseNum < 1) {
                        $report[] = "Dòng " . ($i - 1) . " - Ca thi không được để trống";
                    }

                    $temp = [
                        'group_id' => $group_id,
                        'group_name' => $group_name,
                        'psubject_code' => $psubject_code,
                        'psubject_name' => $psubject_name,
                        'student_login' => $user_code_import,
                        'slot_eos' => $slot_import ?? null,
                        'room_name' => $room_name_import ?? null,
                        'course_num' => $courseNum
                    ];

                    $key_group = Str::upper($psubject_code . '-' . $group_name);
                    $result[$key_group][] = $temp;
                }
            }

            $reader->close();

            if ($report != null && count($report) > 0) {
                return $this->redirectWithStatus('danger', implode('<br/>', $report), url()->previous());
            }

            if ($result == null || count($result) <= 0) {
                return $this->redirectWithStatus('danger', 'Không thể import file excel. Không tìm thấy dữ liệu. Vui lòng thử lại', url()->previous());
            }

            // foreach ($result as $item) {
            //     if ($item != null && count($item) > 1) {
            //         return $this->redirectWithStatus('danger', 'Không thể import file excel. 1 môn chỉ có 1 ngày thi EOS', url()->previous());
            //     }
            // }

            //lưu lại dữ liệu
            DB::beginTransaction();

            foreach ($result as $key => $list_group) {
                foreach ($list_group as $date_eos => $group) {
                    GroupEOS::updateOrCreate(
                        [
                            'group_id' => $group['group_id'],
                            'group_name' => $group['group_name'],
                            'psubject_code' => $group['psubject_code'],
                            'psubject_name' => $group['psubject_name'],
                            'student_login' => $group['student_login'],
                        ],
                        [
                            'term_id' => $term_id,
                            'course_session' => $group['course_num'],
                            'lastmodifier_login' => $user_login,
                            'date_eos' => '',
                            'slot_eos' => $group['slot_eos'],
                            'room_name' => $group['room_name']
                        ],
                    );
                }
            }

            DB::commit();
            // DB::rollback();

            return $this->redirectWithStatus('success', 'Xếp lịch thi EOS thành công', url()->previous());
        } catch (\Throwable $th) {
            DB::rollback();

            Log::error("---------dont------------");
            Log::error("---------err start process_import_xep_lich_thi_eos  " . auth()->user()->user_login . " ------------");
            Log::error($th);
            Log::error("---------err end process_import_xep_lich_thi_eos ------------");
            return $this->redirectWithStatus('danger', 'Có lỗi xảy ra. Không thể import file excel!');
        }
    }

    public function export_lich_thi_eos(Request $request)
    {
        $terms = [];
        $blocks = [];
        $ds_bo_mon = Department::select('id', 'department_name', 'dean')->get();
        $ds_mon = [];
        $ds_lop = [];

        $terms = Term::orderBy('id', 'desc')->get();

        $term_id = $request->term_id;
        if ($term_id != null && $term = Term::where('id', $term_id)->first() != null) {
            $blocks = Block::where('term_id', $term_id)->get();
            $block_id = $request->block_id;
            $block_search = null;
            if ($block_id) {
                $block_search = $blocks->where('id', $block_id)->first();
            }

            $department_id = $request->department_id;
            if ($department_id != null && $department_id > 0) {
                $subject = Subject::where('department_id', $department_id)->get();

                //lấy tất cả môn học online
                $listSubjectOnline = Subject::getListSubjectOnline(true);

                $ds_mon = Course::when($department_id, function ($query) use ($subject) {
                    $query->whereIn('subject_id', $subject->pluck('id'));
                })
                    ->whereIn('psubject_code', $listSubjectOnline)
                    ->orderBy('psubject_code')->where('term_id', $term_id)->get();

                $course_id = $request->course_id;
                if ($course_id != null && $course_id > 0) {
                    $course_search = $ds_mon->where('id', $course_id)->pluck('id');

                    $ds_lop = Group::whereIn('body_id', $course_search)->where('list_group.is_virtual', 0)
                        ->where('pterm_id', $term_id)
                        ->when($block_search, function ($query) use ($block_search) {
                            $query->where('end_date', '>=', $block_search->start_day)->where('end_date', '<=', $block_search->end_day);
                        })
                        ->whereIn('psubject_code', $listSubjectOnline)
                        ->where('type', 1)
                        ->where(function ($q) {
                            $q->where('list_group.group_name', 'not like', "TL_%")
                                ->whereRaw('LENGTH(list_group.group_name) < 20');
                        })
                        ->orderBy('id', 'desc')
                        ->get();
                }
            }
        }

        return view('admin_v1.eos.export_lich_thi_eos', [
            'terms' => $terms,
            'blocks' => $blocks,
            'ds_bo_mon' => $ds_bo_mon,
            'ds_mon' => $ds_mon,
            'ds_lop' => $ds_lop,
        ]);
    }

    public function process_export_lich_thi_eos(Request $request)
    {
        try {
            ini_set('memory_limit', '-1');
            set_time_limit(0);
            \Debugbar::disable();

            $term_id = $request->term_id;
            $block_id = $request->block_id;
            $department_id = $request->department_id;
            $course_id = $request->course_id;
            $group_id = $request->group_id;
            $user_login = auth()->user()->user_login;

            if ($term_id == null || $term_id <= 0 || $department_id == null || $department_id <= 0) {
                return $this->redirectWithStatus('danger', 'Vui lòng chọn bộ môn cần in danh sách sinh viên thi EOS!', url()->previous());
            }

            $term = Term::where('id', $term_id)->first();
            if ($term == null) {
                return $this->redirectWithStatus('danger', 'Không tìm thấy kỳ cần in danh sách sinh viên thi EOS! Vui lòng thử lại!', url()->previous());
            }

            //b1: lấy tất cả danh sách lớp thi EOS trong kỳ và điều kiện đã chọn
            //lấy tất cả môn học online
            $listSubjectOnline = Subject::getListSubjectOnline(true);

            $subject = Subject::where('department_id', $department_id)->get();
            $ds_mon = Course::when($department_id, function ($query) use ($subject) {
                $query->whereIn('subject_id', $subject->pluck('id'));
            })
                ->whereIn('psubject_code', $listSubjectOnline)
                ->orderBy('psubject_code')->where('term_id', $term_id)->get();

            $query = Group::query();
            if ($course_id != null && $course_id > 0) {
                $course_search = $ds_mon->where('id', $course_id)->pluck('id');
                $query = $query->whereIn('body_id', $course_search);
            } else {
                $course_search = $ds_mon->pluck('id');
                $query = $query->whereIn('body_id', $course_search);
            }

            $query = $query->where('list_group.is_virtual', 0)->where('pterm_id', $term_id);

            $blocks = Block::where('term_id', $term_id)->get();
            $block_search = null;
            if ($block_id) {
                $block_search = $blocks->where('id', $block_id)->first();
            }

            $query = $query->when($block_search, function ($query) use ($block_search) {
                $query->where('end_date', '>=', $block_search->start_day)->where('end_date', '<=', $block_search->end_day);
            });

            $query = $query->whereIn('psubject_code', $listSubjectOnline);

            if ($group_id != null && $group_id > 0) {
                $query = $query->where('id', '=', $group_id);
            }

            $query = $query->where('type', 1);
            $query = $query->where(function($q){
                $q->where('list_group.group_name','not like', "TL_%")
                    ->whereRaw('LENGTH(list_group.group_name) < 20');
            });
            $query = $query->orderBy('id', 'desc');
            $main_search = $query->pluck('id');

            if ($main_search == null || count($main_search) <= 0) {
                return $this->redirectWithStatus('danger', 'Không tìm thấy môn cần in ra danh sách thi EOS! Vui lòng thử lại!', url()->previous());
            }

            $ds_thi_eos = GroupEOS::select(
                DB::raw("group_id, group_name, psubject_code, psubject_name, date_eos, GROUP_CONCAT( DISTINCT slot_eos SEPARATOR ', ' ) AS slot_eos, GROUP_CONCAT( DISTINCT room_name SEPARATOR ', ' ) AS room_name")
            )
                ->whereIn('group_id', $main_search)
                ->whereIn('psubject_code', $listSubjectOnline)
                ->groupBy('group_id', 'group_name', 'date_eos', 'psubject_code', 'psubject_name')
                ->get();

            if ($ds_thi_eos == null || count($ds_thi_eos) <= 0) {
                return $this->redirectWithStatus('danger', 'Không tìm thấy môn cần in ra danh sách thi EOS! Vui lòng xếp lịch trước khi export!', url()->previous());
            }

            //nếu chưa xếp hết lịch thi EOS => in ra dòng trắng
            $ds_eos_remains = [];
            if (count($ds_thi_eos) < count($main_search)) {
                foreach ($main_search as $group_id) {
                    if (!in_array($group_id, $ds_thi_eos->pluck('group_id')->toArray())) {
                        $group = Group::where('id', '=', $group_id)->first();

                        $temp = [
                            'group_id' => $group_id,
                            'group_name' => $group->group_name,
                            'psubject_code' => $group->psubject_code,
                            'date_eos' => '',
                            'slot_eos' => '',
                            'room_name' => ''
                        ];

                        array_push($ds_eos_remains, $temp);
                    }
                }

                $ds_thi_eos = $ds_thi_eos->toArray();
                if ($ds_eos_remains != null && count($ds_eos_remains) > 0) {
                    foreach ($ds_eos_remains as $value) {
                        array_unshift($ds_thi_eos, $value);
                    }
                }
            }

            $excel_info = [];
            $file_name = now()->format('d_m_y_h_i_s_') . 'danh_sach_thi_eos' . '.xlsx';
            $export = new LichThiEOSMutipleExport($ds_thi_eos, $excel_info);
            return Excel::download($export, $file_name);
        } catch (\Throwable $th) {
            Log::error("---------dont------------");
            Log::error("---------err start process_export_lich_thi_eos)" . " ------------");
            Log::error($th);
            Log::error("---------err end process_export_lich_thi_eos ------------");
            return $this->redirectWithStatus('danger', 'Có lỗi xảy ra. Không thể export file excel!');
        }
    }

    public function redirectWithStatus($type, $messages, $route = null)
    {
        return redirect($route ?? url()->previous())->with(['status' => ['type' => $type, 'messages' => $messages]]);
    }

    public function validateNgayThi($date)
    {
        try {
            $format = "Y-m-d";
            if (date($format, strtotime($date)) == date($date)) {
                return true;
            } else {
                return false;
            }
        } catch (\Throwable $th) {
            return false;
        }
    }

    /**
     * Datatable ajax request
     *
     * @return \Illuminate\Http\FeedbackdataTable
     */
    public function datatable(GroupEosDataTable $datatable)
    {
        return $datatable->build()->toJson();
    }

    function syncGraduateEos(Request $request)
    {
        return $this->eosRepository->syncGraduateEos($request);
    }
}
