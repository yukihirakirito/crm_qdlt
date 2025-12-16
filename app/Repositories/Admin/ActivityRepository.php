<?php


namespace App\Repositories\Admin;


use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Lib;
use App\Models\SystemLog;
use App\Models\Fu\Group;
use App\Models\Fu\GroupMember;
use App\Models\Dra\T1UserRole;
use App\Models\Fu\Activity;
use App\Models\Fu\ActivityGroup;
use App\Models\Fu\ActivityLeader;
use App\Models\Fu\Area;
use App\Models\Fu\Block;
use App\Models\Fu\Course;
use App\Models\Fu\Room;
use App\Models\Fu\Slot;
use App\Models\Fu\Subject;
use App\Models\Fu\Term;
use App\Models\SessionType;
use App\Models\T7\SyllabusPlan;
use App\Repositories\BaseRepository;
use App\Models\Fu\User;
use Carbon\Carbon;

class ActivityRepository extends BaseRepository
{
    const SESSION_ONLINE = 18;
    const SESSION_REMOTE = 20;
    const SESSION_REMOTE2 = 21;
    const FORMAT_COMPARE = 'd/m/Y';
    public function getModel()
    {
        return Activity::class;
    }

    public function index($request)
    {
        ini_set('max_execution_time', -1);
        ini_set('memory_limit', '-1');
        $today = now();
        $area_id = $request->area_id;
        $area_id2 = $request->get('area_id', null);
        $searchActivity = $request->get('search_activity', null);
        $day = $request->day;
        $listRoomActive = null;
        if (!$day) {
            $day = $today->format('Y-m-d');
        }
        
        $area = Area::all();
        if (!$area_id) {
            $area_id = $area->firstWhere('display_order', 1);
        } else {
            $area_id = $area->firstWhere('id', $area_id);
        }

        $area_name = $area_id->area_name;
        $slots = Slot::where('lock', 0)->orderBy('slot_id')->get();
        $union = Activity::query()
        ->select([
            'activity.*',
            'list_group.group_name'
        ])
        ->join('room', 'room.id', '=', 'activity.room_id')
        ->leftJoin('list_group', 'list_group.id', '=', 'activity.groupid')
        ->whereNull('list_group.id')
        ->when($day, function ($query, $day) {
            $query->where('day', '>=', $day);
        });
    
        $activities = Activity::query()
            ->select([
                'activity.*',
                'list_group.group_name'
            ])
            ->join('room', 'room.id', '=', 'activity.room_id')
            ->join('list_group', 'list_group.id', '=', 'activity.groupid')
            ->where('list_group.is_virtual', 0)
            ->when($searchActivity, function($q) use ($searchActivity){
                $searchActivity = trim($searchActivity);
                return $q->where(function($sub) use ($searchActivity) {
                    $sub->where('list_group.group_name', 'LIKE', "%$searchActivity%")
                        ->orWhere('room.room_name', 'LIKE', "%$searchActivity%")
                        ->orWhere('activity.leader_login', 'LIKE', "%$searchActivity%")
                        ->orWhere('list_group.skill_code', 'LIKE', "%$searchActivity%");
              
                    });
            })
            ->when($day, function ($query, $day) {
                $query->where('day', '>=', $day);
            })
            ->when($area_id2, function($query, $area_id2) {
                $query->where('activity.area_id', $area_id2);
            })
            ->union($union)
            ->orderBy('id', 'DESC')
            ->orderBy('slot', 'ASC') 
            ->get();


        if ($area_name == 'E-Learning' || ($searchActivity != null && $searchActivity != '')) {
            $rooms_temp = $activities;
        } else {
            $slot_temp = [];
            foreach ($slots as $slot) {
                $slot->slot_start = Carbon::createFromTimeString($slot->slot_start);
                $slot->slot_end = Carbon::createFromTimeString($slot->slot_end);
                $slot_temp[$slot->slot_id] = (object) [
                    'session_description' => null,
                    'leader_login' => null,
                    'groupid' => null,
                    'group_name' => null,
                    'subject_code' => null,
                    'attendance'=> 0,
                    'url_room_online' => null,
                    'description' => ''
                ];
            }

            if ($searchActivity != null) {
                $listRoomActive = $activities->pluck('room_id')->toArray();
            }

            $rooms = Room::where('is_deleted', 0)->when($area_id, function($query, $area_id) {
                $query->where('area_id', $area_id->id);
            })->orderBy('room_name', 'asc');

            $rooms = $rooms->get();

            $rooms_temp = $rooms->pluck('room_name', 'id');
            foreach ($rooms_temp as $key => $room) {
                $slot_have_activity = $slot_temp;
                $temp = $activities->where('room_id', $key);
                foreach ($temp as $item)
                {
                    $slot_have_activity[$item->slot] = (object) [
                        'session_description' => $item->session_description,
                        'group_name' => $item->group_name,
                        'groupid' => $item->groupid,
                        'leader_login' => $item->leader_login,
                        'subject_code' => $item->psubject_code,
                        'attendance' => $item->done,
                        'url_room_online' => $item->url_room_online,
                        'description' => $item->description ?? "",
                        'room_id' => $key,
                        'day' => $item->day,
                        'slot' => $item->slot
                    ];
                }

                $rooms_temp[$key] = (object) [
                    'room_name' => $room,
                    'room_detail' => (object) $slot_have_activity,
                ];
            }
        }

        // dd($rooms_temp);
        // dd($activities->where('room_id', 279));
        $day = $request->get('day') != null ? $this->getDay(date('l', strtotime(request('day')))) . ", " . date('d/m/Y', strtotime(request('day'))) :  $this->getDay(date('l'))  . ", " . now()->format('d/m/Y');
        $terms = Term::orderBy('id', 'desc')->get(); 
        return $this->view('activity.index', [
            'slots' => $slots,
            'rooms' => $rooms_temp,
            'area' => $area,
            'terms' => $terms,
            'area_name' => $area_name,
            'list_room_show' => $listRoomActive,
            'day' => $day
        ]);
    }

    public function import($request)
    {
        $file = $request->file('file');
        if (!$data = $this->importDataFromFile($file)) {
            return $this->redirectWithStatus('danger', 'Không có sinh viên nào để import hoặc file tải lên bị lỗi', url()->previous());
        }

        $report = $this->process($data,$request->term_id, [
            'day' => 'excel',
            'action' => 'create',
            'old_id_activity' => [],
        ]);

        return $this->redirectWithStatus(is_array($report) ? 'success':'danger', is_array($report) ? implode('<br>', $report):$report, url()->previous());
    }

    public function importForm()
    {
        $term = Lib::getTermDetails();
        $terms = Term::where('is_locked', 0)->orderBy('id', 'desc')->get();

        return $this->view('activity.import', [
            'term' => $term,
            'terms' => $terms,
        ]);
    }

    public function importExam($request)
    {
        try {
            $request->validate([
                'file' => 'required' // mimes:xlsx,xls,csv'
            ], [
                'file.required' => "File import không được bỏ trống",
                'file.mimes' => "Không đúng định dạng file (xlsx, xls, csv)"
            ]);
            $file = $request->file('file');
            if ($file == null || !$data = $this->importDataFromFile($file)) {
                return redirect()->back()->with([
                    'reports' => [
                        [
                            'msg' => 'Không có sinh viên nào để import hoặc file tải lên bị lỗi!',
                            'status' => 0,
                        ],
                    ]
                ]);
            }
            $passEos = $request->get('pass_eos', -1);
            $report = $this->processExam($data, $passEos, $request->term_id, [
                'day' => 'excel',
                'action' => 'update',
            ]);
            return redirect()->back()->with([
                'reports' => $report
            ]);
        } catch (\Throwable $th) {
            Log::error($th);
            return redirect()->back()->with([
                'reports' => [
                    [
                        'msg' => 'Có lỗi xảy ra trong quá trình import dữ liệu!',
                        'status' => 0,
                    ],
                ]
            ]);
        }
    }

    public function importExamForm()
    {
        // $term = Lib::getTermDetails();
        $terms = Term::where('is_locked', 0)->orderBy('id', 'desc')->get();

        return $this->view('activity.importExam', [
            // 'term' => $term,
            'terms' => $terms,
        ]);
    }

    public static function process($data, $term_id, $options = [])
    {
        $report = [];
        foreach ($data as $key => $value) {
            $data[$key] = array_map('trim', $value);
        }

        // Group by kiểm tra trùng phòng + buổi
        $listDataCheckGroup = call_user_func(function () use ($data) {
            $resRoomCheck = [];
            $resGroupCheck = [];
            $resGroupTeacher = [];
            foreach ($data as $key => $value) {
                // Kiểm tra Phòng xem trùng không
                $conflictRoom = $value[0] . '-' . $value[1] . '-' . $value[2];
                $resRoomCheck[$conflictRoom]['conflict'][] = $key;
                if (!isset($resRoomCheck[$conflictRoom]['info'])) {
                    $resRoomCheck[$conflictRoom]['info'] = [
                        'time' => $value[0],
                        'slot' => $value[1],
                        'room' => $value[2],
                    ];
                }

                // Kiểm tra Lớp trùng ca không?
                $conflictGroupSlot = $value[0] . '-' . $value[1] . '-' . $value[4] . '-' . $value[6];
                $resGroupCheck[$conflictGroupSlot]['conflict'][] = $key;
                if (!isset($resGroupCheck[$conflictGroupSlot]['info'])) {
                    $resGroupCheck[$conflictGroupSlot]['info'] = [
                        'time' => $value[0],
                        'slot' => $value[1],
                        'subject_code' => $value[4],
                        'group_name' => $value[6],
                        'course_slot' => [$value[5]]
                    ];
                } else {
                    $resGroupCheck[$conflictGroupSlot]['info']['course_slot'][] = $value[5];
                }

                // Kiểm tra giảng viên ?
                $conflictTeacher = $value[0] . '-' . $value[1] . '-' . $value[3];
                $resGroupTeacher[$conflictTeacher]['conflict'][] = $key;
                if (!isset($resGroupTeacher[$conflictTeacher]['info'])) {
                    $resGroupTeacher[$conflictTeacher]['info'] = [
                        'time' => $value[0],
                        'slot' => $value[1],
                        'leader_login' => $value[3],
                    ];
                }
            }

            $resRoomCheck = array_filter($resRoomCheck, function ($a) {
                return count($a['conflict']) > 1;
            });

            $resGroupCheck = array_filter($resGroupCheck, function ($a) {
                return count($a['conflict']) > 1;
            });

            $resGroupTeacher = array_filter($resGroupTeacher, function ($a) {
                return count($a['conflict']) > 1;
            });

            return [$resRoomCheck, $resGroupCheck, $resGroupTeacher];
        });

        $listLineError = [];
        // kiểm tra xem trùng phòng không
        foreach ($listDataCheckGroup[0] as $value) {
            $listLineError = array_merge($listLineError, $value['conflict']);
            $report[] = "Dòng (" . implode(', ', $value['conflict']) . "): Trùng phòng " . $value['info']['room'] . " slot " . $value['info']['slot'];
        }

        // Kiểm tra Lớp trùng ca không?
        foreach ($listDataCheckGroup[1] as $value) {
            $listLineError = array_merge($listLineError, $value['conflict']);
            $report[] = "Dòng (" . implode(', ', $value['conflict']) . "): Lớp " . $value['info']['group_name'] . " trùng lịch học buổi " . implode(', ', $value['info']['course_slot']);
        }
        
        // Kiểm tra giảng viên ?
        foreach ($listDataCheckGroup[2] as $value) {
            $listLineError = array_merge($listLineError, $value['conflict']);
            $report[] = "Dòng (" . implode(', ', $value['conflict']) . "): Giảng viên " . $value['info']['leader_login'] . " trùng lịch dạy";
        }
        
        $listLineError = array_values(array_unique($listLineError));
        $action = $options['action'];
        $old_id = $options['old_id_activity'];
        $group = $options['group'] ?? null;
        $whoIs = auth()->user()->user_login;
        $term_detail = Term::find($term_id);
        $term_name = $term_detail->term_name;
        $rooms = $listRooms = Room::where('is_deleted', 0)->get();
        $users = User::whereIn('user_level', [1,2,11,4,13])->get();
        $subjects = Subject::all();
        $area = Area::where('inactive', 0)->get();
        $slots = Slot::all();
        $blocks = Block::where('term_id', $term_id)->get();
        $syllabus = [];
        $course = [];
        $groups = [];
        $group_id = [];
        $activity_not_online = Activity::whereNotIn('id', $old_id)
        ->where('is_online', 0)
        ->where('slot', '<', 7)
        ->where('term_id', $term_id);

        if ($group != null) {
            $activity_not_online =  $activity_not_online->where('groupid', '!=', $group->id);
        }

        $roomOnline = Room::where('room_name', 'Học Online')
        ->where('capacity', '>', 100)
        ->first();
        $activity_not_online =  $activity_not_online->get();
        $activity_not_online_detail = [];
        $activity_leader = [];
        foreach ($activity_not_online as $item) {
            $activity_not_online_detail[$item->day][$item->room_id][$item->slot] = [
                'id' => $item->groupid,
                'course_slot' => $item->course_slot,
            ];
            $activity_leader[$item->leader_login][$item->day][$item->slot] = $item->id;
        }

        $session = SessionType::all();
        DB::beginTransaction();
        try {
            foreach ($data as $key => $item) {
                if (!isset($item[0]) || !isset($item[1]) || !isset($item[2]) || !isset($item[3]) || !isset($item[4]) || !isset($item[5]) || !isset($item[6])) {
                    $report[] = "Dòng $key: Dữ liệu không đúng";
                    continue;
                }

                // Kiểm tra dòng lỗi
                if (in_array($key, $listLineError)) {
                    continue;
                }

                $day = trim($item[0]);
                if ($day && (isset($options['day']) && $options['day'] == 'excel')) {
                    $day = Carbon::createFromTimestamp(($day - 25569) * 86400)->format('Y-m-d');
                }

                $slot = trim($item[1]);
                $room_name = trim($item[2]);
                $teacher = trim($item[3]);
                $subject_code = trim($item[4]);
                $course_session = trim($item[5]);
                $group_name = trim($item[6]);
                $is_online = 0;
                $current_key = "Dòng $key:";
                if (!$subjects->contains('subject_code', $subject_code)) {
                    $report[] = "$current_key Môn học không tồn tại";
                    continue;
                }
                $subject = $subjects->firstWhere('subject_code', $subject_code);
                if (!isset($syllabus[$subject->subject_code])) {
                    $course_e = Course::where('subject_id', $subject->id)->where('term_id', $term_id)->first();
                    if (!$course_e) {
                        $report[] = "$current_key Khoá học không tồn tại";
                        continue;
                    }

                    $course[$subject->id] = [
                        'syllabus_id' => $course_e->syllabus_id,
                        'course_id' => $course_e->id,
                        'attendance_required' => $course_e->attendance_required,
                    ];
                    $plan = SyllabusPlan::where('syllabus_id', $course_e->syllabus_id)->get();
                    foreach ($plan as $item_syllabus) {
                        $syllabus[$subject->subject_code][$item_syllabus->course_session] = $item_syllabus->session_type;
                    }
                }

                if (!isset($syllabus[$subject->subject_code][$course_session])) {
                    $report[] = "$current_key Buổi không tồn tại trong syllabus";
                    continue;
                }

                if (!isset($groups[$group_name][$subject->subject_code])) {
                    $group = Group::where('group_name', $group_name)->where('list_group.is_virtual', 0)->where('pterm_id', $term_id)->where('syllabus_id', $course[$subject->id]['syllabus_id'])->where('body_id', $course[$subject->id]['course_id'])->first();

                    if (!$group) {
                        $group = Group::create([
                            'lastmodifier_login' => $whoIs,
                            'body_id' => $course[$subject->id]['course_id'],
                            'group_name' => $group_name,
                            'psubject_id' => $subject->id,
                            'psubject_name' => $subject->subject_name,
                            'psubject_code' => $subject->subject_code,
                            'skill_code' => $subject->skill_code,
                            'department_id' => $subject->department_id,
                            'pterm_id' => $term_id,
                            'pterm_name' => $term_name,
                            'num_of_credit' => $subject->num_of_credit,
                            'start_date' => $term_detail->startday,
                            'end_date' => $term_detail->endday,
                            'syllabus_id' => $course[$subject->id]['syllabus_id'],
                            'attendance_required' => $course[$subject->id]['attendance_required'],
                        ]);
                    }
                    
                    $groups[$group->group_name][$subject->subject_code] = [
                        'id' => $group->id,
                        'group_name' => $group->group_name,
                        'body_id' => $group->body_id,
                        'syllabus_id' => $group->syllabus_id,
                    ];
                }

                $session_type = $syllabus[$subject->subject_code][$course_session];
                if (!$slots->contains('slot_id', $slot) && $slot > 0) {
                    $report[] = "$current_key Ca không tồn tại";
                    continue;
                }
                
                if (!$listRooms->contains('room_name', $room_name)) {
                    $report[] = "$current_key Phòng không tồn tại";
                    continue;
                }

                if (!$users->contains('user_login', $teacher)) {
                    $report[] = "$current_key Tên giảng viên không tồn tại";
                    continue;
                }
                
                if ($action == 'create') {
                    if ($session_type == self::SESSION_ONLINE || $session_type == self::SESSION_REMOTE2) {
                        $room_name = $roomOnline->room_name;
                        $is_online = 1;
                        $has_activity = Activity::where('groupid', $groups[$group_name][$subject->subject_code]['id'])->where('course_slot', $course_session)->count();
                        if ($has_activity) {
                            $report[] = "$current_key Buổi học đã tồn tại";
                            continue;
                        }
                    } else {
                        if (($session_type == self::SESSION_REMOTE2 || $session_type == self::SESSION_REMOTE)) {
                            $room_name = $roomOnline->room_name;
                        }

                        $room_id = $listRooms->firstWhere('room_name', $room_name)->id;
                        if (isset($activity_not_online_detail[$day][$room_id][$slot])) {
                            $report[] = "$current_key Phòng đã được sử dụng $day - $room_id - $slot";
                            continue;
                        }

                        if (isset($activity_leader[$teacher][$day][$slot])) {
                            $report[] = "$current_key Trùng lịch giảng viên $teacher - $day - $slot";
                            continue;
                        }
                    }
                } else {                    
                    if ($session_type == self::SESSION_ONLINE || $session_type == self::SESSION_REMOTE2) {
                        $room_name = $roomOnline->room_name;
                        $_room = Room::join('area','area.id','=','room.area_id')
                            ->whereNull('area.is_offline_area')
                            ->inRandomOrder()
                            ->limit(1)
                            ->get([
                                'room.*'
                            ]);
                        $rooms = $_room;
                        $_room = $_room[0];
                        $_room = $roomOnline;
                        $room_detail = $_room;
                        $room_id = $_room->id;
                        $is_online = 1;
                        $result_activity = Activity::where('groupid', $groups[$group_name][$subject->subject_code]['id'])
                        ->where('course_slot', $course_session)
                        ->first();
                        $oldData = [
                            'slot' => (int)$result_activity->slot,
                            'day' => $result_activity->day,
                            'leader_login' => $result_activity->leader_login,
                            'room_name' => $result_activity->room_name,
                            'room_id' => (int)$result_activity->room_id,
                            'is_online' => (int)$result_activity->is_online
                        ];

                        // echo "AC ID: $result_activity->id<br>";
                        $result_activity->slot = $slot;
                        $result_activity->day = $day;
                        $result_activity->leader_login = $teacher;
                        $result_activity->room_name = $room_detail->room_name;
                        $result_activity->room_id = $room_detail->id;
                        $result_activity->is_online = $is_online;
                        $newData = [
                            'slot' => (int)$result_activity->slot,
                            'day' => $result_activity->day,
                            'leader_login' => $result_activity->leader_login,
                            'room_name' => $result_activity->room_name,
                            'room_id' => (int)$result_activity->room_id,
                            'is_online' => (int)$result_activity->is_online
                        ];

                        if (serialize($oldData) != serialize($newData)) {
                            $changeData = [];
                            foreach ($newData as $keyChange => $valuChange) {
                                if ($oldData[$keyChange] != $newData[$keyChange]) {
                                    $changeData[] = "{ $keyChange: từ (" . $oldData[$keyChange] . ') thành (' . $newData[$keyChange] . ') }';
                                }
                            }

                            if($oldData['slot'] != $newData['slot'] || $oldData['day'] != $newData['day']) {
                                $slotChange = $newData['slot'];
                                $dayChange = $newData['day'];
                                $dayChange = Carbon::createFromDate($dayChange)->format('Y-m-d');
                                $dataCheckConfig = DB::select("SELECT
                                    group_member.member_login,
                                    activity.group_name,
                                    activity.groupid,
                                    activity.psubject_code 
                                FROM
                                    group_member
                                    JOIN activity ON group_member.groupid = activity.groupid 
                                WHERE
                                    member_login IN ( SELECT member_login FROM group_member WHERE groupid = ? ) 
                                    AND activity.groupid != ?
                                    AND DAY = ? 
                                    AND slot = ? 
                                    AND slot > 0", [$group->id, $group->id, $dayChange, $slotChange]);
                                // kiểm tra lịch học trùng sinh viên
                                if (count($dataCheckConfig) > 0) {
                                    foreach ($dataCheckConfig as $dataCofig) {
                                        $report[] = "$current_key [ngày: $dayChange][ca: $slotChange] sinh viên $dataCofig->member_login Trùng lịch học với lớp $dataCofig->group_name ($dataCofig->groupid) Môn $dataCofig->psubject_code";
                                    }

                                    continue;
                                }
                            }
                            // tạo log chuyển lịch
                            $strUpdate = implode(', ', $changeData);
                            SystemLog::create([
                                'actor' => auth()->user()->user_login,
                                'object_name' => "group",
                                'log_time' => now(),
                                'action' => "update activity",
                                'description' => auth()->user()->user_login . " Đổi thông tin buổi học $result_activity->course_slot($result_activity->id): $strUpdate",
                                'relation_login' => '',
                                'object_id' => $result_activity->groupid,
                                'relation_id' => 0,
                                'brief' => "update activity",
                                'from_ip' => request()->ip(),
                                'nganh_cu' => '',
                                'nganh_moi' => '',
                                'ky_chuyen_den' => 0,
                                'ky_thu_cu' => 0,
                            ]);
                        }
                        $result_activity->save();
                        if ($oldData['leader_login'] != $newData['leader_login']) {
                            ActivityLeader::where('activity_id', $result_activity->id)->update([
                                'leader_login' => $teacher,
                            ]);
                        }

                        $report[] = "$current_key Cập nhật buổi học online thành công";
                        continue;
                    } else {
                        if (($session_type == self::SESSION_REMOTE2 || $session_type == self::SESSION_REMOTE) && in_array($subject->skill_code, ['ENT111', 'ENT121', 'ENT211', 'ENT221'])) {
                            $slot = 8;
                            $_room = $roomOnline;
                            $room_id = $listRooms->firstWhere('room_name', $roomOnline->room_name)->id;
                            $room_detail = $listRooms->firstWhere('room_name', $roomOnline->room_name);
                            $area_detail = $area->firstWhere('id', $room_detail->area_id);
                            $slot_detail = $slots->firstWhere('slot_id', $slot);
                        } else {
                            $room_id = $listRooms->firstWhere('room_name', $room_name)->id;
                            $room_detail = $listRooms->firstWhere('room_name', $room_name);
                            $area_detail = $area->firstWhere('id', $room_detail->area_id);
                            $slot_detail = $slots->firstWhere('slot_id', $slot);
                        }
                        
                        if (
                            isset($activity_not_online_detail[$day][$room_id][$slot]) 
                            && $activity_not_online_detail[$day][$room_id][$slot]['id'] != $groups[$group_name][$subject->subject_code]['id'] 
                            && ($slot < 7 && $slot > 0)
                            // && $activity_not_online_detail[$day][$room_id][$slot]['course_slot'] != $course_session
                        ) {
                            $report[] = "$current_key [ngày: $day][$room_id][ca: $slot] Phòng đã được sử dụng";
                            continue;
                        }

                        if (isset($activity_leader[$teacher][$day][$slot])
                            && ($slot < 7 && $slot > 0)
                            // &&
                            // $activity_not_online_detail[$day][$room_id][$slot]['id'] !=
                            // $groups[$group_name][$subject->subject_code]['id'] &&
                            // $activity_not_online_detail[$day][$room_id][$slot]['course_slot'] !=
                            // $course_session
                        ) {
                            $report[] = "$current_key Trùng lịch giảng viên $teacher - $day - $slot";
                            continue;
                        }

                        $result_activity = Activity::where('groupid', $groups[$group_name][$subject->subject_code]['id'])
                        ->where('course_slot', $course_session)
                        ->first();
                        $oldData = [
                            'slot' => (int)$result_activity->slot,
                            'day' => $result_activity->day,
                            'leader_login' => $result_activity->leader_login,
                            'room_name' => $result_activity->room_name,
                            'room_id' => (int)$result_activity->room_id,
                            'is_online' => (int)$result_activity->is_online,
                            'area_id' => (int)$result_activity->area_id,
                            'area_name' => $result_activity->area_name,
                            'start_time' => $result_activity->start_time,
                            'end_time' => $result_activity->end_time,
                        ];

                        echo "AC OFF ID: $result_activity->id<br>";
                        $result_activity->slot = $slot;
                        $result_activity->day = $day;
                        $result_activity->leader_login = $teacher;
                        $result_activity->room_name = $room_detail->room_name;
                        $result_activity->room_id = $room_detail->id;
                        $result_activity->is_online = $is_online;
                        $result_activity->area_id = $room_detail->area_id;
                        $result_activity->area_name = $area_detail->area_name;
                        $result_activity->start_time = "$day " . ($slot_detail->slot_start ?? "");
                        $result_activity->end_time = "$day " . ($slot_detail->slot_end ?? "");
                        $newData = [
                            'slot' => (int)$result_activity->slot,
                            'day' => $result_activity->day,
                            'leader_login' => $result_activity->leader_login,
                            'room_name' => $result_activity->room_name,
                            'room_id' => (int)$result_activity->room_id,
                            'is_online' => (int)$result_activity->is_online,
                            'area_id' => (int)$result_activity->area_id,
                            'area_name' => $result_activity->area_name,
                            'start_time' => $result_activity->start_time,
                            'end_time' => $result_activity->end_time,
                        ];
                        if (serialize($oldData) != serialize($newData)) {
                            $changeData = [];
                            foreach ($newData as $keyChange => $valuChange) {
                                if ($oldData[$keyChange] != $newData[$keyChange]) {
                                    $changeData[] = "{ $keyChange: từ (" . $oldData[$keyChange] . ') thành (' . $newData[$keyChange] . ') }';
                                }
                            }

                            if($oldData['slot'] != $newData['slot'] || $oldData['day'] != $newData['day']) {
                                $slotChange = $newData['slot'];
                                $dayChange = $newData['day'];
                                $dataCheckConfig = DB::select("SELECT
                                    group_member.member_login,
                                    activity.group_name,
                                    activity.groupid,
                                    activity.psubject_code 
                                FROM
                                    group_member
                                    JOIN activity ON group_member.groupid = activity.groupid 
                                WHERE
                                    member_login IN ( SELECT member_login FROM group_member WHERE groupid = ? ) 
                                    AND activity.groupid != ?
                                    AND DAY = ? 
                                    AND slot = ? 
                                    AND slot < 7
                                    AND slot > 0", [$group->id, $group->id, $dayChange, $slotChange]);
                                // kiểm tra lịch học trùng sinh viên
                                if (count($dataCheckConfig) > 0) {
                                    foreach ($dataCheckConfig as $dataCofig) {
                                        $report[] = "$current_key [ngày: $dayChange][ca: $slotChange] sinh viên $dataCofig->member_login Trùng lịch học với lớp $dataCofig->group_name ($dataCofig->groupid) Môn $dataCofig->psubject_code";
                                    }

                                    continue;
                                }
                            }
                            
                            // tạo log chuyển lịch
                            $strUpdate = implode(', ', $changeData);
                            SystemLog::create([
                                'actor' => auth()->user()->user_login,
                                'object_name' => "group",
                                'log_time' => now(),
                                'action' => "update activity",
                                'description' => auth()->user()->user_login . " Đổi thông tin buổi học $result_activity->course_slot($result_activity->id): $strUpdate",
                                'relation_login' => '',
                                'object_id' => $result_activity->groupid,
                                'relation_id' => 0,
                                'brief' => "update activity",
                                'from_ip' => request()->ip(),
                                'nganh_cu' => '',
                                'nganh_moi' => '',
                                'ky_chuyen_den' => 0,
                                'ky_thu_cu' => 0,
                            ]);
                        }

                        $result_activity->save();
                        if ($oldData['leader_login'] != $newData['leader_login']) {
                            ActivityLeader::where('activity_id', $result_activity->id)->update([
                                'leader_login' => $teacher,
                            ]);
                        }

                        $report[] = "$current_key Cập nhật buổi học thành công";
                        continue;
                    }
                }

                if (($session_type == self::SESSION_REMOTE2 || $session_type == self::SESSION_REMOTE) && in_array($subject->skill_code, ['ENT111', 'ENT121', 'ENT211', 'ENT221'])) {
                    $slot = 8;
                    $_room = $roomOnline;
                    $room_detail = $listRooms->firstWhere('room_name', $roomOnline->room_name);
                    $session_detail = $session->firstWhere('id', $session_type);
                    $area_detail = $area->firstWhere('id', $room_detail->area_id);
                    $slot_detail = $slots->firstWhere('slot_id', $slot);
                } else {
                $room_detail = $listRooms->firstWhere('room_name', $room_name);
                $session_detail = $session->firstWhere('id', $session_type);
                $area_detail = $area->firstWhere('id', $room_detail->area_id);
                $slot_detail = $slots->firstWhere('slot_id', $slot);
                }
                
                $group_id[$group->id] = $group->id;
                $activity = Activity::create([
                    'day' => $day,
                    'slot' => $slot,
                    'room_id' => $room_detail->id,
                    'groupid' => $groups[$group_name][$subject->subject_code]['id'],
                    'course_slot' => $course_session,
                    'leader_login' => $teacher,
                    'lastmodifier_login' => $whoIs,
                    'create_time' => now(),
                    'lastmodified_time' => now(),
                    'description' => $session_detail->session_type,
                    'room_name' => $room_detail->room_name,
                    'psubject_id' => $subject->id,
                    'psubject_name' => $subject->subject_name,
                    'short_subject_name' => $subject->short_name,
                    'psubject_code' => $subject->subject_code,
                    'session_description' => $session_detail->session_type,
                    'pterm_name' => $term_name,
                    'term_id' => $term_id,
                    'group_name' => $groups[$group_name][$subject->subject_code]['group_name'],
                    'course_id' => $groups[$group_name][$subject->subject_code]['body_id'],
                    'session_type' => $session_detail->id,
                    'psyllabus_id' => $groups[$group_name][$subject->subject_code]['syllabus_id'],
                    'area_id' => $room_detail->area_id,
                    'area_name' => $area_detail->area_name,
                    'department_id' => $subject->department_id,
                    'start_time' => "$day " . $slot_detail->slot_start,
                    'end_time' => "$day " . $slot_detail->slot_end,
                    'is_online' => $is_online,
                ]);
                ActivityGroup::create([
                    'activity_id' => $activity->id,
                    'groupid' => $activity->groupid,
                    'term_id_cache' => $activity->term_id,
                    'group_name' => $activity->group_name,
                    'session_type_group' => $activity->session_type,
                ]);
                ActivityLeader::create([
                    'activity_id' => $activity->id,
                    'leader_login' => $activity->leader_login,
                ]);

                if ($session_type != self::SESSION_ONLINE && $session_type != self::SESSION_REMOTE2) {
                    $activity_not_online_detail[$day][$room_detail->id][$slot] = [
                        'id' => $activity->groupid,
                        'course_slot' => $activity->course_slot,
                    ];
                    $activity_leader[$teacher][$day][$slot] = $activity->id;
                }

                $report[] = "$current_key Import thành công";
            }

            $get_activity_id = ActivityGroup::select('activity_id')->whereIn('groupid', $group_id)->get();
            $get_date_min_max = Activity::select('groupid', DB::raw('min(day) as min'), DB::raw('max(day) as max'))
            ->leftJoin('session_type', 'activity.session_type', '=', 'session_type.id')
            ->whereIn('id', $get_activity_id)
            ->where('course_slot', '>', 0)
            ->where('session_type.is_exam', 0)
            ->groupBy('groupid')
            ->get();

            $block_id = 0;
            $block_name = '';
            foreach ($get_date_min_max as $date_min_max) {
                foreach ($blocks as $block) {
                    if ($block->start_day <= $date_min_max->min && $block->end_day >= $date_min_max->min) {
                        $block_id = $block->id;
                        $block_name = $block->block_name;
                    }
                }

                Group::where('id', $date_min_max->groupid)->update([
                    'start_date' => $date_min_max->min,
                    'end_date' => $date_min_max->max,
                    'block_id' => $block_id,
                    'block_name' => $block_name,
                ]);
            }

            DB::commit();
            // DB::rollback();
        } catch (\Exception $e) {
            DB::rollback();
            Log::error($e);
            $report[] = "Đã xảy ra lỗi!";
        }

        return $report;
    }

    public static function processExam($data, $passEos, $term_id, $options = [])
    {
        try {
            // Lấy danh sách môn EOS nếu tích vào bỏ check trùng môn EOS
            $listSubjecCodeEos = [];

            $report = [];
            foreach ($data as $key => $value) {
                $data[$key] = array_map('trim', $value);
            }
            $action = $options['action'];
            $whoIs = auth()->user()->user_login;
            $term_detail = Term::find($term_id);
            $term_name = $term_detail->term_name;
            $rooms = Room::where('is_deleted', 0)->get();
            $users = User::whereIn('user_level', [1,2,4,11])->get();
            $subjects = Subject::all();
            $area = Area::where('inactive', 0)->get();
            $slots = Slot::all();
            $blocks = Block::where('term_id', $term_id)->get();
            
            // Group by kiểm tra trùng phòng + buổi
            $listDataCheckGroup = call_user_func(function () use ($data) {
                $resRoomCheck = [];
                $resGroupCheck = [];
                $resGroupTeacher = [];

                foreach ($data as $key => $value) {
                    // bỏ check trùng ca không
                    if ($value[1] == 0 || $value[1] == '0') {
                        continue;
                    }

                    // Kiểm tra Phòng xem trùng không
                    $conflictRoom = $value[0] . '-' . $value[1] . '-' . $value[2];
                    $resRoomCheck[$conflictRoom]['conflict'][] = $key;
                    if (!isset($resRoomCheck[$conflictRoom]['info'])) {
                        $resRoomCheck[$conflictRoom]['info'] = [
                            'time' => $value[0],
                            'slot' => $value[1],
                            'room' => $value[2],
                        ];
                    }

                    // Kiểm tra Lớp trùng ca không?
                    $conflictGroupSlot = $value[0] . '-' . $value[1] . '-' . $value[4] . '-' . $value[6];
                    $resGroupCheck[$conflictGroupSlot]['conflict'][] = $key;
                    if (!isset($resGroupCheck[$conflictGroupSlot]['info'])) {
                        $resGroupCheck[$conflictGroupSlot]['info'] = [
                            'time' => $value[0],
                            'slot' => $value[1],
                            'subject_code' => $value[4],
                            'group_name' => $value[6],
                            'course_slot' => [$value[5]]
                        ];
                    } else {
                        $resGroupCheck[$conflictGroupSlot]['info']['course_slot'][] = $value[5];
                    }

                    // Kiểm tra giảng viên ?
                    $conflictTeacher = $value[0] . '-' . $value[1] . '-' . $value[3];
                    $resGroupTeacher[$conflictTeacher]['conflict'][] = $key;
                    if (!isset($resGroupTeacher[$conflictTeacher]['info'])) {
                        $resGroupTeacher[$conflictTeacher]['info'] = [
                            'time' => $value[0],
                            'slot' => $value[1],
                            'leader_login' => $value[3],
                        ];
                    }
                }

                $resRoomCheck = array_filter($resRoomCheck, function ($a) {
                    return count($a['conflict']) > 1;
                });

                $resGroupCheck = array_filter($resGroupCheck, function ($a) {
                    return count($a['conflict']) > 1;
                });

                $resGroupTeacher = array_filter($resGroupTeacher, function ($a) {
                    return count($a['conflict']) > 1;
                });

                return [$resRoomCheck, $resGroupCheck, $resGroupTeacher];
            });

            $listLineError = [];
            // kiểm tra xem trùng phòng không
            foreach ($listDataCheckGroup[0] as $value) {
                $listLineError = array_merge($listLineError, $value['conflict']);
                $report[] = [
                    'msg' => "Dòng (" . implode(', ', $value['conflict']) . "): Trùng phòng " . $value['info']['room'] . " slot " . $value['info']['slot'],
                    'status' => 0,
                ];
            }

            // Kiểm tra Lớp trùng ca không?
            // foreach ($listDataCheckGroup[1] as $value) {
            //     $listLineError = array_merge($listLineError, $value['conflict']);
            //     $fail[] = "Dòng (" . implode(', ', $value['conflict']) . "): Lớp " . $value['info']['group_name'] . " trùng lịch học buổi " . implode(', ', $value['info']['course_slot']);
            // }
            
            // Kiểm tra giảng viên ?
            foreach ($listDataCheckGroup[2] as $value) {
                $listLineError = array_merge($listLineError, $value['conflict']);
                $report[] = [
                    'msg' => "Dòng (" . implode(', ', $value['conflict']) . "): Giảng viên " . $value['info']['leader_login'] . " trùng lịch dạy",
                    'status' => 0,
                ];
            }

            $listLineError = array_values(array_unique($listLineError));
            $syllabus = [];
            $course = [];
            $groups = [];
            $group_id = [];
            if (isset($options['group'])) {
                $activity_not_online = Activity::select([
                    'id',
                    'day',
                    'room_id',
                    'slot',
                    'groupid',
                    'course_slot',
                    'group_name',
                    'leader_login',
                ])
                // ->where('is_online', 0)
                ->where('slot', '<', 16)
                ->where('term_id', $term_id)
                ->where('groupid', '!=', $options['group']->id)
                ->get();
            } else {
                $dataSubject = array_unique(array_column($data, 4));
                $dataGroupName = array_unique(array_column($data, 6));
                $activity_not_online = Activity::select([
                    'id',
                    'day',
                    'room_id',
                    'slot',
                    'groupid',
                    'course_slot',
                    'group_name',
                    'leader_login',
                ])
                // ->where('is_online', 0)
                ->where('slot', '<', 16)
                ->whereIn('psubject_code', $dataSubject)
                ->whereIn('group_name', $dataGroupName)
                ->where('term_id', $term_id)
                ->get();
            }

            $activity_not_online_detail = [];
            $activity_leader = [];
            foreach ($activity_not_online as $item) {
                $activity_not_online_detail[$item->day][$item->room_id][$item->slot] = [
                    'id' => $item->groupid,
                    'group_name' => $item->group_name,
                    'course_slot' => $item->course_slot,
                    'activity_id' => $item->id,
                ];

                $activity_leader[$item->leader_login][$item->day][$item->slot] = $item->id;
            }
            $getDataErr = null;
            $session = SessionType::all();            

            $initDataForCheck = call_user_func(function () use ($data, $term_detail, &$getDataErr, $action) {
                $dataTrim = $data;

                // Lấy danh sách course dựa vào môn học import lên
                $listSubjectCodeImport = array_unique(array_column($dataTrim, 4));
                $listCourseByTerms = Course::select([
                    'course.*',
                    DB::raw('count(t7_syllabus_plan.id) as total_session_by_syllabus'),
                    DB::raw('GROUP_CONCAT(t7_syllabus_plan.course_session) as list_session_by_syllabus'),
                ])
                ->join('t7_syllabus_plan', 'course.syllabus_id', '=', 't7_syllabus_plan.syllabus_id')
                ->where('course.term_id', $term_detail->id)
                ->whereIn('course.psubject_code', $listSubjectCodeImport)
                ->groupBy('course.id')
                ->get();
                
                // Lấy danh sách slot
                $listRoom = Room::where('is_deleted', 0)->get();
                
                // Lấy danh sách lớp dựa vào môn học
                $listGroup = Group::where('list_group.pterm_id', $term_detail->id)
                    ->whereIn('list_group.psubject_code', $listSubjectCodeImport)
                    ->get();

                $listTeacher = User::select(['id', 'user_login'])
                    ->where('user.user_level', '!=', 3)
                    ->pluck('user_login')
                    ->toArray();
                
                $dataGroup = [];
                $datCourseSession = [];
                foreach ($dataTrim as $key => $value) {
                    if(empty($value[0]) && empty($value[1]) && empty($value[2]) && empty($value[3]) && empty($value[4]) && empty($value[5]) && empty($value[6])) {
                        continue;
                    }
                    $datCourseSession["$value[0] - $value[1]"][] = $value[6];
                    if (!isset($dataGroup["$value[6]($value[4])"])) {
                        $dataGroup["$value[6]($value[4])"] = [
                            'check_group' => false, // kiểm tra đã quét tới lớp chưa?
                            'check_error' => false, // kiểm tra lớp xem có bị sai không 
                            'checked_error' => false, // Kiểm tra đã quét qua chưa 
                            'group' => null, // 
                            'has_group' => null, // Biến kiểm tra nếu có lớp
                            'message' => [], // Thông báo
                            'infor_session' => [], // Thông tin buổi học
                            'infor_session_number' => [], // Thông tin từng buổi học
                            'course' => null, // khóa học
                            'list_session_by_syllabus' => [],
                            // 'checkDayError' => true, // Kiểm tra ngày lỗi
                        ];
                    }
                    
                    $dayCheck = trim($value[0]);
                    if (!is_numeric($dayCheck)) {
                        $dayCheck = strtotime($dayCheck);
                    }

                    if (!is_numeric($dayCheck) && $action == 'create') {
                        $dataGroup["$value[6]($value[4])"]['checkDayError'] = false;
                        $dataGroup["$value[6]($value[4])"]['check_error'] = true;
                        $dataGroup["$value[6]($value[4])"]['message'][] = [
                            'msg' => "Lớp $value[6] ($value[4]): Tại dòng $key Ngày \"$dayCheck\" không đúng định dạng",
                            'status' => 0,
                        ];
                    }


                    // Thêm vào danh sách lịch học
                    $dataGroup["$value[6]($value[4])"]['infor_session'][] = $value;
                    $dataGroup["$value[6]($value[4])"]['infor_session_number'][] = $value[5];
                    
                    // Kiểm tra Giảng viên
                    if (!in_array($value[3], $listTeacher)) {
                        $dataGroup["$value[6]($value[4])"]['has_group'] = true;
                        $dataGroup["$value[6]($value[4])"]['message'][] = [
                            'msg' => "Lớp $value[6] ($value[4]): Giảng viên $value[3] Không tồn tại",
                            'status' => 0,
                        ];
                    }

                    // Kiểm tra Đã có lớp chưa ?
                    $groupObj = $listGroup
                    ->where('psubject_code', $value[4])
                    ->where('group_name', $value[6])
                    ->first();
                    if ($groupObj != null) {
                        // if ($action == 'create') {
                        //     $dataGroup["$value[6]($value[4])"]['check_error'] = true;
                        //     $dataGroup["$value[6]($value[4])"]['message'][] = "lớp $value[6] ($value[4]): Đã tồn tại";
                        // }

                        $dataGroup["$value[6]($value[4])"]['group'] = $groupObj;
                        $dataGroup["$value[6]($value[4])"]['has_group'] = true;
                    }

                    // Kiểm tra môn học có trong kỳ không
                    $listCourseByTerm = $listCourseByTerms->where('psubject_code', $value[4])->first();
                    if (!$listCourseByTerm) {
                        $dataGroup["$value[6]($value[4])"]['check_error'] = true;
                        $dataGroup["$value[6]($value[4])"]['message'][] = [
                            'msg' => "Lớp $value[6] ($value[4]): Môn học $value[4] trong kỳ $term_detail->term_name",
                            'status' => 0,
                        ];
                        // continue;
                    }

                    $getDataErr = [$value, $listCourseByTerm];
                    // Set course
                    if ($dataGroup["$value[6]($value[4])"]['course'] == null) {
                        $dataGroup["$value[6]($value[4])"]['course'] = $listCourseByTerm;
                        $dataGroup["$value[6]($value[4])"]['list_session_by_syllabus'] = explode(',', $listCourseByTerm->list_session_by_syllabus);
                    }

                    // Kiểm tra buổi học có tồn tại trong syllabus không
                    if (!in_array($value[5], $dataGroup["$value[6]($value[4])"]['list_session_by_syllabus'])) {
                        $dataGroup["$value[6]($value[4])"]['check_error'] = true;
                        $dataGroup["$value[6]($value[4])"]['message'][] = [
                            'msg' => "Lớp $value[6] ($value[4]): Buổi học $value[5] không tồn tại trong syllabus",
                            'status' => 0,
                        ];
                    }

                    // Kiểm tra room
                    $roomObj = $listRoom->where('room_name', $value[2])->first();
                    if (!$roomObj) {
                        $dataGroup["$value[6]($value[4])"]['check_error'] = true;
                        $dataGroup["$value[6]($value[4])"]['message'][] = [
                            'msg' => "Lớp $value[6] ($value[4]): Phòng $value[2] không tồn tại",
                            'status' => 0,
                        ];
                        // continue;
                    }

                    // Lịch học
                    $checkExistData = array_search($value[5], array_column($dataGroup["$value[6]($value[4])"]['infor_session'], 'course_session'));
                    if ($checkExistData !== false) {
                        $dataGroup["$value[6]($value[4])"]['check_error'] = true;
                        $dataGroup["$value[6]($value[4])"]['message'][] = [
                            'msg' => "Lớp $value[6] ($value[4]): Lịch học buổi $value[5] đã tồn tại",
                            'status' => 0,
                        ];
                    }
                }
                
                foreach ($dataGroup as $key => $value) {
                    if ($value['check_error'] == true) {
                        continue;
                    }

                    // Lọc lại report
                    $dataGroup[$key]['message'] = array_values(array_unique($dataGroup[$key]['message']));
                    if (
                        $action == 'create' 
                        && $dataGroup[$key]['course']->total_session_by_syllabus != count($dataGroup[$key]['infor_session']) 
                        && $value['has_group'] == false
                    ) {
                        $dataGroup[$key]['check_error'] = true;
                        $dataGroup[$key]['message'][] = "Lớp $key: Danh sách buổi học không đủ " . count($dataGroup[$key]['infor_session']) . "/". $dataGroup[$key]['course']->total_session_by_syllabus;
                    }

                    // Kiểm tra buổi học số
                    $dataCheckConflictSession = array_count_values($value['infor_session_number']);
                    $dataCheckConflictSession = array_filter($dataCheckConflictSession, function ($a) {
                        return $a > 1;
                    });

                    // if (count($dataCheckConflictSession) > 0) {
                    //     $dataCheckConflictSession = array_keys($dataCheckConflictSession);
                    //     $dataGroup[$key]['check_error'] = true;
                    //     $dataGroup[$key]['message'][] = [
                    //         'msg' => "Lớp $key: Bị trùng buổi thi " . implode(", ", $dataCheckConflictSession),
                    //         'status' => 0,
                    //     ];
                    // }
                }

                return [
                    'listCourseByTerms' => $listCourseByTerms,
                    'dataImport' => $dataGroup,
                ];
            });

            $listCourseByTerms = $initDataForCheck['listCourseByTerms'];
            $dataImport = $initDataForCheck['dataImport'];
            $plans = [];
            $listGroupErr = [];
            $listActivityIdByGroup = [];
            foreach ($data as $key => $item) {
                // Kiểm tra dòng lỗi
                if (in_array($key, $listLineError)) {
                    continue;
                }

                if (!isset($item[0]) || !isset($item[1]) || !isset($item[2]) || !isset($item[3]) || !isset($item[4]) || !isset($item[5]) || !isset($item[6])) {
                    $report[] = [
                        'msg' => "Dòng $key: Dữ liệu không đúng",
                        'status' => 0,
                    ];
                    continue;
                }

                $dateString = $item[0]; 
                $date = Carbon::createFromFormat('d/m/Y', $dateString);
                $day = $date->format('Y-m-d');
                $slot = trim($item[1]);
                $room_name = trim($item[2]);
                $teacher = trim($item[3]);
                $subject_code = trim($item[4]);
                $course_session = trim($item[5]);
                $group_name = trim($item[6]);


                // Kiểm tra dữ liệu đầu vào
                if (isset($dataImport["$group_name($subject_code)"])) {
                    $dataCheck = $dataImport["$group_name($subject_code)"];
                    if ($dataCheck['check_error'] == true) {
                        if ($dataCheck['checked_error'] == false) {
                            $dataImport["$group_name($subject_code)"]['checked_error'] = true;
                            $report = array_merge($report, $dataCheck['message']);
                        } 
                        
                        continue;
                    } 
                }

                $is_online = 0;
                $current_key = "Dòng $key:";
                if (!$subjects->contains('subject_code', $subject_code)) {
                    $report[] = [
                        'msg' => "$current_key Môn học không tồn tại",
                        'status' => 0,
                    ];
                    continue;
                }

                $subject = $subjects->firstWhere('subject_code', $subject_code);
                if (!isset($syllabus[$subject->subject_code])) {
                    // echo "$subject->id<br>";
                    // $course_e = Course::where('subject_id', $subject->id)->where('term_id', $term_id)->first();
                    $course_e = $listCourseByTerms->where('subject_id', $subject->id)->where('term_id', $term_id)->first();
                    if (!$course_e) {
                        $report[] = [
                            'msg' => "$current_key Khoá học không tồn tại",
                            'status' => 0,
                        ];
                        continue;
                    }
                    $course[$subject->id] = [
                        'syllabus_id' => $course_e->syllabus_id,
                        'course_id' => $course_e->id,
                        'attendance_required' => $course_e->attendance_required,
                    ];

                    if (!isset($plans[$course_e->syllabus_id])) {
                        $plans[$course_e->syllabus_id] = SyllabusPlan::where('syllabus_id', $course_e->syllabus_id)->get();
                    }
                    
                    // $plan = SyllabusPlan::where('syllabus_id', $course_e->syllabus_id)->get();
                    $plan = $plans[$course_e->syllabus_id];
                    foreach ($plan as $item_syllabus) {
                        $syllabus[$subject->subject_code][$item_syllabus->course_session] = $item_syllabus->session_type;
                    }
                }

                if (!isset($syllabus[$subject->subject_code][$course_session])) {
                    $report[] = [
                        'msg' => "$current_key Buổi không tồn tại trong syllabus",
                        'status' => 0,
                    ];
                    continue;
                }

                // Tạo lớp
                if (!isset($groups[$group_name][$subject->subject_code])) {
                    $group = Group::where('group_name', $group_name)
                    ->where('pterm_id', $term_id)
                    ->where('syllabus_id', $course[$subject->id]['syllabus_id'])
                    ->where('body_id', $course[$subject->id]['course_id'])
                    ->first();

                    // Nếu không thấy lớp
                    if (!$group) {
                        $report[] = [
                            'msg' => "$current_key Lớp không tồn tại",
                            'status' => 0,
                        ];
                        continue;
                    }

                    $listActivityIdByGroup[$group->id] = Activity::where('groupid', $group->id)
                    ->pluck('id')->toArray();
                    $groups[$group->group_name][$subject->subject_code] = [
                        'id' => $group->id,
                        'group_name' => $group->group_name,
                        'body_id' => $group->body_id,
                        'syllabus_id' => $group->syllabus_id,
                    ];
                }

                $session_type = $syllabus[$subject->subject_code][$course_session];
                if (!$slots->contains('slot_id', $slot) && $slot > 0) {
                    $report[] = [
                        'msg' => "$current_key Ca không tồn tại",
                        'status' => 0,
                    ];
                    continue;
                }

                if (!$rooms->contains('room_name', $room_name)) {
                    $report[] = [
                        'msg' => "$current_key Phòng không tồn tại",
                        'status' => 0,
                    ];
                    continue;
                }

                if (!$users->contains('user_login', $teacher)) {
                    $report[] = [
                        'msg' => "$current_key Tên giảng viên không tồn tại",
                        'status' => 0,
                    ];
                    continue;
                }

                $room_id = $rooms->firstWhere('room_name', $room_name)->id;
                $room_detail = $rooms->firstWhere('room_name', $room_name);
                $area_detail = $area->firstWhere('id', $room_detail->area_id);
                $slot_detail = $slots->firstWhere('slot_id', $slot);
                $dateCheck = $day;
                if (
                    isset($activity_not_online_detail[$day][$room_id][$slot]) && 
                    $activity_not_online_detail[$day][$room_id][$slot]['id'] != $groups[$group_name][$subject->subject_code]['id'] 
                    && $slot > 0
                    // && $activity_not_online_detail[$day][$room_id][$slot]['course_slot'] != $course_session
                ) {
                    if ($passEos != 1) {
                        $report[] = [
                            'msg' => "$current_key Phòng đã được sử dụng bởi lớp " . ($activity_not_online_detail[$day][$room_id][$slot]['group_name'] ?? ""),
                            'status' => 0,
                        ];
                        continue;
                    } elseif (!in_array($subject->subject_code, $listSubjecCodeEos)) {
                        $report[] = [
                            'msg' => "$current_key Phòng đã được sử dụng bởi lớp " . ($activity_not_online_detail[$day][$room_id][$slot]['group_name'] ?? ""),
                            'status' => 0,
                        ];
                        continue;
                    }
                }

                if (isset($activity_leader[$teacher][$day][$slot]) && ($slot < 16 && $slot > 0)
                    &&
                    !in_array($activity_leader[$teacher][$day][$slot], $listActivityIdByGroup[$groups[$group_name][$subject->subject_code]['id']])
                ) {
                    if ($passEos != 1) {
                        $report[] = [
                            'msg' => "$current_key Trùng lịch giảng viên",
                            'status' => 0,
                        ];
                        continue;
                    } elseif (!in_array($subject->subject_code, $listSubjecCodeEos)) {
                        $report[] = [
                            'msg' => "$current_key Trùng lịch giảng viên",
                            'status' => 0,
                        ];
                        continue;
                    }
                }

                // $result_activity = Activity::where('groupid', $groups[$group_name][$subject->subject_code]['id'])->where('course_slot', $course_session)->first();
                // if ($result_activity) {
                //     $report[] = [
                //         'msg' => "$current_key Lớp không tồn tại",
                //         'status' => 0,
                //     ];
                //     continue;
                // }
                // $oldData = [
                //     'slot' => (int)$result_activity->slot,
                //     'day' => $result_activity->day,
                //     'leader_login' => $result_activity->leader_login,
                //     'room_name' => $result_activity->room_name,
                //     'room_id' => (int)$result_activity->room_id,
                //     'is_online' => (int)$result_activity->is_online,
                //     'area_id' => (int)$result_activity->area_id,
                //     'area_name' => $result_activity->area_name,
                //     'start_time' => $result_activity->start_time,
                //     'end_time' => $result_activity->end_time,
                // ];

                // $result_activity->slot = $slot;
                // $result_activity->day = $day;
                // $result_activity->leader_login = $teacher;
                // $result_activity->room_name = $room_detail->room_name;
                // $result_activity->room_id = $room_detail->id;
                // $result_activity->is_online = $is_online;
                // $result_activity->area_id = $room_detail->area_id;
                // $result_activity->area_name = $area_detail->area_name;
                // $result_activity->start_time = "$day " . ($slot_detail->slot_start ?? "");
                // $result_activity->end_time = "$day " . ($slot_detail->slot_end ?? "");
                // $newData = [
                //     'slot' => (int)$result_activity->slot,
                //     'day' => $result_activity->day,
                //     'leader_login' => $result_activity->leader_login,
                //     'room_name' => $result_activity->room_name,
                //     'room_id' => (int)$result_activity->room_id,
                //     'is_online' => (int)$result_activity->is_online,
                //     'area_id' => (int)$result_activity->area_id,
                //     'area_name' => $result_activity->area_name,
                //     'start_time' => $result_activity->start_time,
                //     'end_time' => $result_activity->end_time,
                // ];

                // if (serialize($oldData) != serialize($newData)) {
                //     $changeData = [];
                //     foreach ($newData as $keyChange => $valuChange) {
                //         if (in_array($keyChange, ['day', 'start_time', 'end_time'])) {
                //             $oldCheck = strtotime($oldData[$keyChange]);
                //             $newCheck = strtotime($newData[$keyChange]);
                //             if ($oldCheck != $newCheck) {
                //                 $changeData[] = "{ $keyChange: từ (" . $oldData[$keyChange] . ') thành (' . $newData[$keyChange] . ') }';
                //             }
                //         } else {
                //             if ($oldData[$keyChange] != $newData[$keyChange]) {
                //                 $changeData[] = "{ $keyChange: từ (" . $oldData[$keyChange] . ') thành (' . $newData[$keyChange] . ') }';
                //             }
                //         }
                //     }

                //     if($oldData['slot'] != $newData['slot'] || $oldData['day'] != $newData['day']) {
                //         $slotChange = $newData['slot'];
                //         $dayChange = $newData['day'];
                //         $dataCheckConfig = DB::select("SELECT
                //             group_member.member_login,
                //             activity.group_name,
                //             activity.groupid,
                //             activity.psubject_code 
                //         FROM
                //             group_member
                //             JOIN activity ON group_member.groupid = activity.groupid 
                //             LEFT JOIN list_group ON group_member.groupid = list_group.id 
                //         WHERE
                //             member_login IN ( SELECT member_login FROM group_member WHERE groupid = ? ) 
                //             AND activity.groupid != ?
                //             AND activity.DAY = ? 
                //             AND activity.slot = ? 
                //             AND activity.slot < 7
                //             AND list_group.type = ?
                //             AND activity.slot > 0", [$group->id, $group->id, $dayChange, $slotChange, $group->type]);
                //         // kiểm tra lịch học trùng sinh viên
                //         if (count($dataCheckConfig) > 0) {
                //             foreach ($dataCheckConfig as $dataCofig) {
                //                 $report[] = [
                //                     'msg' => "$current_key [ngày: $dayChange][ca: $slotChange] sinh viên $dataCofig->member_login Trùng lịch học với lớp $dataCofig->group_name ($dataCofig->groupid) Môn $dataCofig->psubject_code",
                //                     'status' => 0,
                //                 ];
                //             }

                //             continue;
                //         }
                //     }
                    
                //     // tạo log chuyển lịch
                //     if (count($changeData) > 0) {
                //         $strUpdate = implode(', ', $changeData);
                //         SystemLog::create([
                //             'actor' => auth()->user()->user_login,
                //             'object_name' => "group",
                //             'log_time' => now(),
                //             'action' => "update activity",
                //             'description' => auth()->user()->user_login . " Đổi thông tin buổi học $result_activity->course_slot($result_activity->id): $strUpdate",
                //             'relation_login' => '',
                //             'object_id' => $result_activity->groupid,
                //             'relation_id' => 0,
                //             'brief' => "update activity",
                //             'from_ip' => request()->ip(),
                //             'nganh_cu' => '',
                //             'nganh_moi' => '',
                //             'ky_chuyen_den' => 0,
                //             'ky_thu_cu' => 0,
                //         ]);
                //     }
                // }

                // $result_activity->save();
                // ActivityLeader::where('activity_id', $result_activity->id)->update([
                //     'leader_login' => $teacher,
                // ]);
                // $report[] = [
                //     'msg' => "$current_key Cập nhật buổi học thành công",
                //     'status' => 1,
                // ];
                // continue;

                $room_detail = $rooms->firstWhere('room_name', $room_name);
                $session_detail = $session->firstWhere('id', $session_type);
                $area_detail = $area->firstWhere('id', $room_detail->area_id);
                $slot_detail = $slots->firstWhere('slot_id', $slot);
                $group_id[$group->id] = $group->id;
                // Thêm lịch
                $activity = Activity::where('course_slot', $course_session)
                ->where('groupid', $groups[$group_name][$subject->subject_code]['id'])
                ->first();
                if (!$activity) {
                    $activity = Activity::create([
                        'day' => $day,
                        'slot' => $slot,
                        'room_id' => $room_detail->id,
                        'groupid' => $groups[$group_name][$subject->subject_code]['id'],
                        'course_slot' => $course_session,
                        'leader_login' => $teacher,
                        'lastmodifier_login' => $whoIs,
                        'create_time' => now(),
                        'lastmodified_time' => now(),
                        'description' => $session_detail->session_type,
                        'room_name' => $room_detail->room_name,
                        'psubject_id' => $subject->id,
                        'psubject_name' => $subject->subject_name,
                        'short_subject_name' => $subject->short_name,
                        'psubject_code' => $subject->subject_code,
                        'session_description' => $session_detail->session_type,
                        'pterm_name' => $term_name,
                        'term_id' => $term_id,
                        'group_name' => $groups[$group_name][$subject->subject_code]['group_name'],
                        'course_id' => $groups[$group_name][$subject->subject_code]['body_id'],
                        'session_type' => $session_detail->id,
                        'psyllabus_id' => $groups[$group_name][$subject->subject_code]['syllabus_id'],
                        'area_id' => $room_detail->area_id,
                        'area_name' => $area_detail->area_name ?? "",
                        'department_id' => $subject->department_id,
                        'start_time' => "$day " . ($slot_detail->slot_start ?? 0),
                        'end_time' => "$day " . ($slot_detail->slot_end ?? 0),
                        'is_online' => $is_online,
                    ]);
                } else {
                    $activity->update([
                        'day' => $day,
                        'slot' => $slot,
                        'room_id' => $room_detail->id,
                        'leader_login' => $teacher,
                        'lastmodifier_login' => $whoIs,
                        'create_time' => now(),
                        'lastmodified_time' => now(),
                        'description' => $session_detail->session_type,
                        'room_name' => $room_detail->room_name,
                        'psubject_id' => $subject->id,
                        'psubject_name' => $subject->subject_name,
                        'short_subject_name' => $subject->short_name,
                        'psubject_code' => $subject->subject_code,
                        'session_description' => $session_detail->session_type,
                        'pterm_name' => $term_name,
                        'term_id' => $term_id,
                        'group_name' => $groups[$group_name][$subject->subject_code]['group_name'],
                        'course_id' => $groups[$group_name][$subject->subject_code]['body_id'],
                        'session_type' => $session_detail->id,
                        'psyllabus_id' => $groups[$group_name][$subject->subject_code]['syllabus_id'],
                        'area_id' => $room_detail->area_id,
                        'area_name' => $area_detail->area_name ?? "",
                        'department_id' => $subject->department_id,
                        'start_time' => "$day " . ($slot_detail->slot_start ?? 0),
                        'end_time' => "$day " . ($slot_detail->slot_end ?? 0),
                        'is_online' => $is_online,
                    ]);
                }

                ActivityGroup::updateOrInsert([
                    'activity_id' => $activity->id,
                    'groupid' => $activity->groupid,
                ]
                ,[
                    'activity_id' => $activity->id,
                    'groupid' => $activity->groupid,
                    'term_id_cache' => $activity->term_id,
                    'group_name' => $activity->group_name,
                    'session_type_group' => $session_detail->id,
                ]);

                ActivityLeader::updateOrInsert([
                    'activity_id' => $activity->id,
                    'leader_login' => $activity->leader_login,
                ]);

                if ($session_type != self::SESSION_ONLINE) {
                    $activity_not_online_detail[$day][$room_detail->id][$slot] = [
                        'id' => $activity->id,
                        'course_slot' => $activity->course_slot,
                    ];
                    $activity_leader[$teacher][$day][$slot] = $activity->id;
                }
                $report[] = [
                    'msg' => "$current_key Import thành công",
                    'status' => 1,
                ];
            }

            // Cập nhập số ngày bắt đầu và kết thúc
            DB::select("UPDATE list_group
                JOIN (
                    SELECT
                        activity.groupid,
                        min(day) as min_Date,
                        max(day) as max_Date
                    FROM
                        activity
                        LEFT JOIN session_type on session_type.id = activity.session_type
                        JOIN list_group ON list_group.id = activity.groupid 
                    WHERE list_group.pterm_id = ?
                        AND list_group.is_virtual = 0 
                    GROUP BY
                        groupid
                ) t1 ON t1.groupid = list_group.id
                SET  list_group.start_date = t1.min_Date, list_group.end_date = t1.max_Date ", [$term_id]
            );

            // Cập nhập Block
            DB::select("UPDATE list_group 
                JOIN block ON (
                    list_group.start_date < block.end_day
                    AND list_group.start_date > block.start_day
                ) 
                SET list_group.block_id = block.id, list_group.block_name = block.block_name
                WHERE list_group.pterm_id = ?
                AND block.term_id = ?
                AND list_group.is_virtual = 0", [$term_id, $term_id]
            );

            if (count($listGroupErr) > 0) {
                $listIdString = implode(',', $listGroupErr);
                // Xóa lịch - gv
                DB::select("DELETE FROM activity_leaders 
                    WHERE activity_leaders.activity_id IN (
                        SELECT id 
                        FROM activity 
                        WHERE activity.groupid IN (?)
                    )", [$listIdString]
                );

                // xóa buổi học
                DB::select("DELETE FROM activity WHERE activity.groupid IN (?)", [$listIdString]);
                DB::select("DELETE FROM list_group WHERE id IN (?)", [$listIdString]);
                // Xóa lớp
                DB::select("DELETE FROM group_member WHERE group_member.groupid IN (?)", [$listIdString]);
            }

            DB::commit();
        } catch (\Throwable $th) {
            Log::error($th);
            DB::rollBack();
            $report[] = [
                'msg' => "Đã xảy ra lỗi!",
                'status' => 0,
            ];
        }

        return $report;
    }


    public function importForm2()
    {
        $term = Lib::getTermDetails();
        $terms = Term::where('is_locked', 0)->orderBy('id', 'desc')->get();

        return $this->view('activity.import_new', [
            'term' => $term,
            'terms' => $terms,
        ]);
    }


    public function importnewSchedule($request)
    {
        // init data
        ini_set('memory_limit', '-1');
        $errorData = null;
        $report = [];
        $whoIs = auth()->user()->user_login;
        $file = $request->file('file');
        $termId = $request->term_id;
        $termDetail = Term::find($termId);
        if (!$datas = $this->importDataFromFile($file)) {
            return $this->redirectWithStatus('danger', 'Không có sinh viên nào để import hoặc file tải lên bị lỗi', url()->previous());
        }

        // kiểm tra giảng viên chính của lớp (sau này sẽ phục FUGE và feedback)
        $listTeacher = User::select([
            'user_login',
            'user_level',
        ])
        ->where('user_level', '!=', 3)
        ->get();
        
        if (count($listTeacher) > 0) {
            $listTeacher = $listTeacher->pluck('user_level', 'user_login')->toArray();
        } else {
            $listTeacher = [];
        }

        $termName = $termDetail->term_name;
        $rooms = Room::query()
        ->select([
            'id',
            'room_name',
            'area_id'
        ])
        ->where('is_deleted', 0)->get();
        $roomArr = call_user_func(function () use ($rooms) {
            $res = [];
            foreach ($rooms as $key => $room) {
                $res[] = [
                    'room_id' => $room->id,
                    'room_name' => $room->room_name,
                    'room_name_up' => strtoupper($room->room_name),
                    'room_name_low' => strtolower($room->room_name)
                ];
            }

            return $res;
        });

        // init data
        $area = Area::where('inactive', 0)->get();
        $users = User::whereIn('user_level', [1,2,11])->get();
        $subjects = Subject::all();
        $slots = Slot::all();
        $blocks = Block::where('term_id', $termId)->get();
        $activityNotOnline = Activity::where('is_online', 0)
        ->where('term_id', $termId)
        ->where('slot', '<', 7)
        ->get();
        $session = SessionType::all();

        // khởi tạo các biến
        $listPlan = [];
        $listCourse = [];
        $activityNotOnlineDetail = [];
        $activityLeader = [];
        $syllabus = [];
        $groups = [];
        $groupIds = [];
        $course = [];
        $listErrorClass = [];
        $listExistGroup = [];
        $listEnglisthCode = ['ENT1125', 'ENT1225', 'ENT2125', 'ENT2225', 'ENT1126', 'ENT1226', 'ENT2126', 'ENT2226'];

        foreach ($activityNotOnline as $item) {
            $activityNotOnlineDetail[$item->day][$item->room_id][$item->slot] = $item->id;
            $activityLeader[$item->leader_login][$item->day][$item->slot] = $item->id;
        }

        $listRoomOnline = Room::where('room_name', 'like', "%Phòng online%")->where('capacity', '>', 100)->get();
        if (count($listRoomOnline) == 0) {
            $listRoomOnline = Room::where('room_name', 'like', "%Google Meet%")->where('capacity', '>', 100)->get();
        }

        $roomOnline = Room::where('room_name', 'Học Online')
        ->where('capacity', '>', 100)
        ->first();
        DB::beginTransaction();
        try {
            foreach ($datas as $key => $item) {
                $errorData = $item;
                $roomId = null;
                $mainTeacher = null;
                if (!isset($item[0]) || !isset($item[1]) || !isset($item[2]) || !isset($item[3]) || !isset($item[4]) || !isset($item[5]) || !isset($item[6])) {
                    $report[] = "Dòng $key: Dữ liệu không đúng";
                    continue;
                }

                // tách dữ liệu đầu vào
                $slot = self::getSlotByString($item[3]);
                $roomName = trim($item[5]);
                $teacher = trim($item[2]);
                $subjectCode = trim($item[1]);
                $startDay = trim($item[6]);
                $groupName = trim($item[0]);
                $subjectDetail = $subjects->firstWhere('subject_code', $subjectCode);
                if (!isset($syllabus[$subjectDetail->subject_code])) {
                    if (!isset($listCourse[$subjectDetail->subject_code])) {
                        $listCourse[$subjectDetail->subject_code] = Course::where('psubject_code', $subjectDetail->subject_code)->where('term_id', $termId)->first();
                    }

                    // nếu không có course
                    $courseDetail = $listCourse[$subjectDetail->subject_code];
                    if (!$courseDetail) {
                        DB::rollback();
                        return $this->redirectWithStatus('danger', 'Khoá học ' . $subjectDetail->subject_code . ' không tồn tại', url()->previous());
                    }

                    $course[$subjectDetail->id] = [
                        'syllabus_id' => $courseDetail->syllabus_id,
                        'course_id' => $courseDetail->id,
                        'attendance_required' => $courseDetail->attendance_required,
                    ];

                    $plan = SyllabusPlan::where('syllabus_id', $courseDetail->syllabus_id)->get();
                    foreach ($plan as $item_syllabus) {
                        $syllabus[$subjectDetail->subject_code][$item_syllabus->course_session] = $item_syllabus->session_type;
                    }
                }

                if (!isset($groups[$groupName][$subjectDetail->subject_code])) {
                    $group = Group::where('group_name', $groupName)->where('list_group.is_virtual', 0)
                    ->where('pterm_id', $termId)
                    ->where('syllabus_id', $course[$subjectDetail->id]['syllabus_id'])
                    ->where('body_id', $course[$subjectDetail->id]['course_id'])
                    ->first();

                    if (!$group) {
                        $group = Group::create([
                            'lastmodifier_login' => $whoIs,
                            'body_id' => $course[$subjectDetail->id]['course_id'],
                            'group_name' => $groupName,
                            'psubject_id' => $subjectDetail->id,
                            'psubject_name' => $subjectDetail->subject_name,
                            'psubject_code' => $subjectDetail->subject_code,
                            'skill_code' => $subjectDetail->skill_code,
                            'department_id' => $subjectDetail->department_id,
                            'pterm_id' => $termId,
                            'pterm_name' => $termName,
                            'num_of_credit' => $subjectDetail->num_of_credit,
                            'start_date' => $termDetail->startday,
                            'end_date' => $termDetail->endday,
                            'syllabus_id' => $course[$subjectDetail->id]['syllabus_id'],
                            'attendance_required' => $course[$subjectDetail->id]['attendance_required'],
                        ]);
                    }

                    $groupIds[] = $group->id;
                    $groups[$group->group_name][$subjectDetail->subject_code] = [
                        'id' => $group->id,
                        'group_name' => $group->group_name,
                        'body_id' => $group->body_id,
                        'syllabus_id' => $group->syllabus_id,
                    ];
                }

                // Kiểm tra lớp đã có lịch chưa 
                $checkHaveActivities = Activity::where('groupid', $groups[$group->group_name][$subjectDetail->subject_code]['id'])->count();
                if ($checkHaveActivities > 0) {
                    $report[] = "$key Lớp học đã có lịch, vui lòng kiểm tra lại";
                    continue;
                }

                if (!$slots->contains('slot_id', $slot) && $slot > 0) {
                    $report[] = "$key Ca không tồn tại";
                    continue;
                }

                // kiểm tra phòng tồn tại hay không
                if (!in_array(strtoupper($roomName), array_column($roomArr, 'room_name_up'))) {
                    $report[] = "$key Phòng $roomName không tồn tại";
                    continue;
                } else {
                    $index = array_filter(array_column($roomArr, 'room_name_up'), function ($a) use ($roomName) {
                        return trim($a) == trim($roomName);
                    });

                    if (sizeof($index) > 0) {
                        $roomName = trim($roomArr[array_keys($index)[0]]['room_name']);
                        $roomId = $roomArr[array_keys($index)[0]]['room_id'];
                    }
                }

                // Kiểm tra tài khoản
                if (!$users->contains('user_login', $teacher)) {
                    $report[] = "$key Tên giảng viên $teacher không tồn tại";
                    Log::error("$key Tên giảng viên $teacher không tồn tại");
                    $listErrorClass[] = $group->id;
                    continue;
                }

                // Kiểm tra tài khoản
                if (!$subjects->contains('subject_code', $subjectCode)) {
                    $report[] = "$key Tên Môn học $subjectCode không tồn tại";
                    Log::error("$key Tên Môn học $subjectCode không tồn tại");
                    $listErrorClass[] = $group->id;
                    continue;
                }

                // lấy danh sách buổi học
                $newData = self::processData($item, $listPlan, $listCourse, $report, $subjectDetail, $termId, $request->get('days_off', ''));
                if ($newData == false) {
                    DB::rollback();
                    return $this->redirectWithStatus('danger', 'Khoá học' . $subjectDetail->subject_code . ' không tồn tại', url()->previous());
                }

                $roomDetail = $rooms->firstWhere('room_name', $roomName);
                // $roomOnline = $listRoomOnline[rand(0, count($listRoomOnline) - 1)];
                $areaDetail = $area->firstWhere('id', $roomDetail->area_id);
                $slotDetail = $slots->firstWhere('slot_id', $slot);
                $groupIds[] = $group->id;
                $check = true;
                $check300 = 0;

                // tạo buổi học
                foreach ($newData as $k => $v) {
                    $sessionDetail = $session->firstWhere('id', $v['type']);
                    $is_online = 0;
                    $roomName = $roomDetail->room_name;

                    // kiểm tra buổi học online
                    if ($v['type'] == self::SESSION_ONLINE || $v['type'] == self::SESSION_REMOTE2) {
                        $roomName = $roomOnline->room_name;
                        $is_online = 1;
                    } 
                    // else {
                    //     if ($v['type'] == self::SESSION_REMOTE && in_array($group->skill_code, ['ENT111', 'ENT121', 'ENT211', 'ENT221'])) {
                    //         $slot = 8;
                    //         $roomName = $roomOnline->room_name;
                    //         $is_online = 1;
                    //         $room_id = $rooms->firstWhere('room_name', $roomName)->id;
                    //     } else {
                    //         $room_id = $rooms->firstWhere('room_name', $roomName)->id;
                    //     }

                    //     if (isset($activityNotOnlineDetail[$v['day_key']][$room_id][$slot]) && $slot < 7) {
                    //         $report[] = "$key lớp $group->name Phòng đã được sử dụng " . $v['day_key'] . " - $room_id - $slot ";
                    //         Log::error("$key: lớp $group->name ($group->id) phòng đã được sử dụng " . $v['day_key'] . " - $room_id - $slot ");
                    //         $listErrorClass[] = $group->id;
                    //         $check = false;
                    //         break;
                    //     }

                    //     if (isset($activityLeader[$teacher][$v['day_key']][$slot]) && $slot < 7) {
                    //         $report[] = "$key lớp $group->name Trùng lịch giảng viên $teacher - " . $v['day_key'] . " - $slot ";
                    //         Log::error("$key: lớp $group->name ($group->id) trùng lịch giảng viên $teacher - " . $v['day_key'] . " - $slot ");
                    //         $listErrorClass[] = $group->id;
                    //         $check = false;
                    //         break;
                    //     }

                    //     if ($v['type'] == self::SESSION_REMOTE2) {
                    //         $roomName = $roomOnline->room_name;
                    //         //xxxxxxxxxxxxxxxxxxxxxxx
                    //         if (in_array($subjectDetail->subject_code, $listEnglisthCode)) {
                    //             $slot = 10;
                    //             $roomName = $roomOnline->room_name;
                    //             $is_online = 1;
                    //         }
                    //     }
                    // }

                    $activity = Activity::create([
                        'day' => $v['day_key'],
                        'slot' => $v['slot'],
                        'room_id' => ($is_online != 1 ? $roomDetail->id : $roomOnline->id),
                        'groupid' => $groups[$groupName][$subjectDetail->subject_code]['id'],
                        'course_slot' => $v['course_session'],
                        'leader_login' => $teacher,
                        'lastmodifier_login' => $whoIs,
                        'create_time' => now(),
                        'lastmodified_time' => now(),
                        'description' => $sessionDetail->session_type,
                        'room_name' => ($roomName ?? $roomDetail->room_name),
                        'psubject_id' => $subjectDetail->id,
                        'psubject_name' => $subjectDetail->subject_name,
                        'short_subject_name' => $subjectDetail->short_name,
                        'psubject_code' => $subjectDetail->subject_code,
                        'session_description' => $sessionDetail->session_type,
                        'pterm_name' => $termName,
                        'term_id' => $termId,
                        'group_name' => $groups[$groupName][$subjectDetail->subject_code]['group_name'],
                        'course_id' => $groups[$groupName][$subjectDetail->subject_code]['body_id'],
                        'session_type' => $sessionDetail->id,
                        'psyllabus_id' => $groups[$groupName][$subjectDetail->subject_code]['syllabus_id'],
                        'area_id' => $roomDetail->area_id,
                        'area_name' => $areaDetail->area_name,
                        'department_id' => $subjectDetail->department_id,
                        'start_time' => $v['day_key'] . " " . $slotDetail->slot_start,
                        'end_time' => $v['day_key'] . " " . $slotDetail->slot_end,
                        'is_online' => $is_online,
                    ]);

                    ActivityGroup::create([
                        'activity_id' => $activity->id,
                        'groupid' => $activity->groupid,
                        'term_id_cache' => $activity->term_id,
                        'group_name' => $activity->group_name,
                        'session_type_group' => $activity->session_type,
                    ]);

                    ActivityLeader::create([
                        'activity_id' => $activity->id,
                        'leader_login' => $activity->leader_login,
                    ]);

                    if ($v['type'] != self::SESSION_ONLINE) {
                        $activityNotOnlineDetail[$v['day_key']][$activity->room_id][$activity->slot] = $activity->id;
                        $activityLeader[$activity->leader_login][$v['day_key']][$activity->slot] = $activity->id;
                    }
                }

                if ($check == false) {
                    $report[] = "$key Import không thành công";
                } else {
                    $report[] = "$key Import thành công";
                }
            }

            $groupIds = array_values(array_unique($groupIds));
            $get_activity_id = ActivityGroup::select('activity_id')->whereIn('groupid', $groupIds)->get();
            $get_date_min_max = Activity::select('groupid', DB::raw('min(day) as min'), DB::raw('max(day) as max'))
            ->leftJoin('session_type', 'activity.session_type', '=', 'session_type.id')
            ->whereIn('id', $get_activity_id)
            ->where('course_slot', '>', 0)
            ->where('session_type.is_exam', 0)
            ->groupBy('groupid')
            ->get();

            $block_id = 0;
            $block_name = '';
            foreach ($get_date_min_max as $date_min_max) {
                foreach ($blocks as $block) {
                    if ($block->start_day <= $date_min_max->min && $block->end_day >= $date_min_max->min) {
                        $block_id = $block->id;
                        $block_name = $block->block_name;
                    }
                }
                
                $dataUpdate = [
                    'start_date' => $date_min_max->min,
                    'end_date' => $date_min_max->max,
                    'block_id' => $block_id,
                    'block_name' => $block_name,  
                ];

                if (isset($listTeacher[$item[2]])) {
                    $dataUpdate['teacher'] = $item[2];
                }

                if ($roomId != null) {
                    $dataUpdate['room_id'] = $roomId;
                }
                
                Group::where('id', $date_min_max->groupid)->update($dataUpdate);
            }

            // xóa lớp lỗi
            foreach($listErrorClass as $id) {
                $checked = Group::where('id', $id)->count();
                if ($checked > 0) {
                    Group::where('id', $id)->delete();
                    GroupMember::where('groupid', $id)->delete();
                    Activity::where('groupid', $id)->delete();
                }
            }

            DB::commit();
            // DB::rollback();
        } catch (\Exception $ex) {
            Log::error($ex);
            DB::rollback();
        }

        foreach($listErrorClass as $id) {
            $check = Group::find($id);
            if ($check) {
                Group::find($id)->delete();
                GroupMember::where('groupid', $id)->delete();
                Activity::where('groupid', $id)->delete();
            }
        }

        return $this->redirectWithStatus('success', implode('<br>', $report), url()->previous());
    }


    /**
     * @author dev
     * tạo danh sách lịch học từ thông tin cho sẵn
     * @param Array $data thông tin đê khởi tạo (giữ đúng key)
        $data = [
            3 => 'S2', // Slot cần thêm
            4 => '24', // danh sách ngày tạo (trong kia là thứ 2 và 4 hàng tuần)
            6 => '06/08/2022' // Ngày bắt đầu của môn học
                              // Hệ thống sẽ tự quét ngày bắt đầu để phù hợp với danh sách ngày trong tuần
                              // Ví dụ 06/08 là "chủ nhật" nhưng lịch là "thứ 2 và 4" hàng tuần
                              // Hệ thống sẽ "tịnh tiến" 1 ngày để ngày 07/08 để khớp với thứ 2
        ];
     * @param Arrray $listPlan lấy khung chương trình từ syllabus, sử dụng tham chiếu giảm tải lượng query vào db
     * @param Arrray $listCourse Lấy khóa học
     * @param Arrray $report Danh sách báo cáo (lỗi và thành công)
     * @param Subject $subject Môn cần tạo lịch
     * @param Integer $termId Id của kỳ
     * @param String $listDayOff '30/04/2022,01/05/2022', // Danh sách ngày nghỉ cần bỏ 
     * 
     * @return Array
     */
    static public function processData($data, &$listPlan, &$listCourse, &$report, $subject, $termId, $listDayOff = "")
    {
        $listEnglisthCode = ['ENT1125', 'ENT1225', 'ENT2125', 'ENT2225', 'ENT1126', 'ENT1226', 'ENT2126', 'ENT2226'];
        $listEnglishSkillCode = ['ENT111','ENT121','ENT211','ENT221'];
        // process raw data
        // 1. kiểm tra khóa học có tồn tại trong kỳ hay không
        if (!isset($listCourse[$subject->subject_code])) {
            $listCourse[$subject->subject_code] = Course::where('subject_id', $subject->id)->where('term_id', $termId)->first();
        }

        // Nếu null thì trả về false
        if ($listCourse[$subject->subject_code] == null) {
            return false;
        }

        $courseDetail = $listCourse[$subject->subject_code];
        // 2. Kiểm tra xem có lịch trình không 
        if (!isset($listPlan[$subject->subject_code][$courseDetail->syllabus_id])) {
            $listPlan[$subject->subject_code][$courseDetail->syllabus_id]['course'] = Course::where('subject_id', $subject->subject_code)->where('term_id', $termId)->first();
            $listPlan[$subject->subject_code][$courseDetail->syllabus_id]['plan'] = SyllabusPlan::where('syllabus_id', $courseDetail->syllabus_id)->orderBy('course_session')->get();
        }

        $planDetail = $listPlan[$subject->subject_code][$courseDetail->syllabus_id];
        $sylabusList = call_user_func(function () use ($planDetail) {
            $res = [];
            foreach ($planDetail['plan'] as $key => $value) {
                $res[] = [
                    'order' => $value->course_session,
                    'title' => $value->description,
                    'type' => $value->session_type
                ];
            }

            return $res;
        });

        $startDay = $data[6];
        $slot = self::getSlotByString($data[3]);
        $slotDefault = $slot; 
        $schoolDays = self::getListDays($data[4]);
        $listDayOff = explode(',', $listDayOff);
        // clear "space" in string
        $listDayOff = array_values(array_filter($listDayOff, function ($a) { if($a != null && trim($a) != "") return $a; }));
        $listDayOff = array_values(array_map(function ($a) { return trim($a); }, $listDayOff));

        /*======== init data ========*/
        $res = [];
        $startDayCarbon = Carbon::createFromFormat('d/m/Y', $startDay);

        $translationPointer = clone $startDayCarbon;
        $startDayRun = $translationPointer->dayOfWeek;
        $checkEnd = false;
        $countCheck = 0;
        $check300 = 1;
        while ($checkEnd != true) {
            for ($i = $startDayRun; $i < 7; $i++) {
                if (in_array($translationPointer->format(self::FORMAT_COMPARE), $listDayOff)) {
                    $translationPointer->addDay();
                    continue;
                }

                if (in_array($translationPointer->dayOfWeek + 1, $schoolDays)) {
                    $dataSet = $sylabusList[$countCheck];
                    if ($sylabusList[$countCheck]['order'] == 300 && $check300 == 0) {
                        $translationPointer->addDay();
                        $check300++;
                        continue;
                    }

                    $slot = $slotDefault;
                    if ($dataSet['type'] == self::SESSION_ONLINE) {
                        $slot = 10;
                    } elseif ($dataSet['type'] == self::SESSION_REMOTE2 || $dataSet['type'] == self::SESSION_REMOTE) {
                        if (in_array($subject->subject_code, $listEnglisthCode)) {
                            $slot = 8;
                        }
                    }

                    $res[] = [
                        'course_session' => $dataSet['order'],
                        'slot' => $slot,
                        'day' => $translationPointer->format('d/m/Y'),
                        'day_key' => $translationPointer->format('Y-m-d'),
                        'type_text' => $dataSet['title'],
                        'type' => $dataSet['type'],
                        'thu' => "Thứ " . ($translationPointer->dayOfWeek == 7 ? 'cn' : ($translationPointer->dayOfWeek + 1))
                    ];

                    $countCheck++;
                    if ($countCheck == sizeof($sylabusList)) {
                        $checkEnd = true;
                        break;
                    }
                }

                $translationPointer->addDay();
            }

            $startDayRun = 0;
        }

        return $res;
    }


    static public function getListDays($strDays)
    {
        return str_split($strDays);
    }

    static public function getSlotByString($str)
    {
        $res = 1;
        switch ($str) {
            case 'S1': case 's1': case 1: $res = 1; break;
            case 'S2': case 's2': case 2: $res = 2; break;
            case 'S3': case 's3': case 3: $res = 3; break;
            case 'S4': case 's4': case 4: $res = 4; break;
            case 'S5': case 's5': case 5: $res = 5; break;
            case 'S6': case 's6': case 6: $res = 6; break;
            case 'S7': case 's7': case 7: $res = 7; break;
            case 'S8': case 's8': case 8: $res = 8; break;
        }

        return $res;
    }

    public function chi_tiet_hoat_dong($request)
    {
        try {
            $room_id    = $request->room_id;
            $day        = $request->day;
            $slot       = $request->slot;

            $res = Activity::where('room_id', $room_id)
            ->whereDate('day', $day)
            ->where('slot', $slot)
            ->first();

            $quyen_diem_danh_muon = T1UserRole::checkPermission(auth()->user(),'attendance_edit');
            $day = $this->get_short_today_string_for_display($day);
            $term = Term::where('endday', '>' ,date('y-m-d', time()))->first();
            return view(
                'admin_v1.activity.chi_tiet_hoat_dong', compact('res', 'day', 'quyen_diem_danh_muon', 'term')
            );
        } catch (\Exception $ex) {
            Log::error("Chi tiết hoạt động");
            Log::error($ex);
        }
    }

    function get_short_today_string_for_display($date)
    {
        $prefix = $this->get_vi_day_of_week_string($date);
        $suffix = 'ngày ' . date('d/m/Y', strtotime($date));
        return $prefix . ', ' . $suffix;
    }

    function get_vi_day_of_week_string($date)
    {
        $day_of_week = date('N', strtotime($date));
        $day_of_week++;
        if ($day_of_week == 8) {
            $string = 'Chủ nhật';
        } else {
            $string = 'Thứ ' . $day_of_week;
        }
        return $string;
    }

    /**
     * @author Giantp7
     * Kiểu tra những môn học đã pass mà vẫn được xếp lớp theo kỳ
     * 
     * @param Request $request 
     * @return View 
     * 
     */
    public function checkPassedSubjectByTerm($request) {
        $termId = $request->get('term_id', null);
        $terms = Term::orderBy('id', 'desc')->get();
        $term = $terms->where('id', $termId)->first();
        if (!$term) {
            return $this->view('activity.check_passed_subject', [
                'datas' => [],
                'terms' => $terms,
            ]);
        }

        $listUserCode = explode(',', $request->get('list_user', ''));
        $listUserCode = array_map('strip_tags', $listUserCode);
        $listUserCode = array_map('trim', $listUserCode);
        $listUserCode    = array_diff($listUserCode, [""]);
        $newListUserLogin = User::whereIn('user_code', $listUserCode)
        ->where('user_level', 3)
        ->pluck('user_login')
        ->toArray();
        
        // ctm_tbl
        $subQrChild = DB::table('group')
            ->select([
                'member_login',
                'list_group.skill_code'
            ])
            ->leftJoin('group_member', 'list_group.id', 'group_member.groupid')
            ->where('pterm_id', $termId)
            ->where('is_virtual', 0)
            ->when((count($newListUserLogin) > 0), function ($query) use ($newListUserLogin) {
                return $query->whereIn('member_login', $newListUserLogin);
            })
            ->whereNotNull('member_login');

        // new_tbl
        $subQr = DB::table('t7_course_result')
            ->select([
                't7_course_result.student_login',
                't7_course_result.psubject_code',
                't7_course_result.skill_code',
                'list_group.group_name',
                'list_group.id AS group_id',
                'list_group.pterm_id',
                'list_group.pterm_name',
                't7_course_result.val',
                't7_course_result.grade'
            ])
            ->join('list_group', 'list_group.id', 't7_course_result.groupid')
            ->joinSub($subQrChild, 'ctm_tbl', function($on) {
                return $on->on('student_login', '=', 'ctm_tbl.member_login')
                ->on('t7_course_result.skill_code', '=', 'ctm_tbl.skill_code');
            })
            ->where('t7_course_result.val', '>', 0)
            ->where('t7_course_result.term_id', '<', $termId)
            ->where('is_virtual', '0')
            ->when((count($newListUserLogin) > 0), function ($query) use ($newListUserLogin) {
                return $query->whereIn('t7_course_result.student_login', $newListUserLogin);
            })
            ->groupBy('t7_course_result.student_login', 't7_course_result.skill_code');

        $datas = GroupMember::select([
            "group_member.member_login",
            "list_group.skill_code",
            "list_group.psubject_code",
            "list_group.group_name",
            "list_group.pterm_id",
            "list_group.id AS group_id",
            DB::raw("list_group.pterm_name AS term_learn"),
            DB::raw("new_tbl.pterm_name AS term_pass"),
            DB::raw("new_tbl.psubject_code AS subject_code_pass"),
            DB::raw("new_tbl.group_id AS group_id_code_pass"),
            DB::raw("new_tbl.group_name AS group_name_code_pass"),
        ])
        ->join('list_group', 'list_group.id', 'group_member.groupid')
        ->leftJoinSub($subQr, 'new_tbl', function($on) {
            return $on->on('group_member.member_login', '=', 'new_tbl.student_login')
            ->on('list_group.skill_code', '=', 'new_tbl.skill_code')
            ->on('list_group.id', '<>', 'new_tbl.skill_code');
        })
        ->where('list_group.pterm_id', $termId)
        ->where('is_virtual', 0)
        ->whereNotNull('new_tbl.pterm_name')
        ->when((count($newListUserLogin) > 0), function ($query) use ($newListUserLogin) {
            return $query->whereIn('group_member.member_login', $newListUserLogin);
        })
        ->get();

        return $this->view('activity.check_passed_subject', [
            'datas' => $datas,
            'terms' => $terms,
        ]);
    }

    private function parseExcelDate($dateValue) {
        if (!$dateValue) return null;
        
        $dateValue = trim($dateValue);
            try {
                return Carbon::parse($dateValue)->format('Y-m-d');
            } catch (\Exception $e) {
                Log::warning("Không thể phân tích ngày từ chuỗi: $dateValue");
                return null;
            }
    }
    

}
