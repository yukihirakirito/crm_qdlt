<?php

namespace App\Repositories\Admin;

use App\Exports\Activity\ScheduleTemplateExport;
use App\Repositories\BaseRepository;
use App\Models\Fu\Term;
use App\Http\Lib;
use App\Models\Dra\CurriCulum;
use App\Models\Dra\Period;
use App\Models\Brand;
use App\Models\Dra\PeriodSubject;
use App\Models\Fu\ActionLog;
use App\Models\Fu\Activity;
use App\Models\Fu\ActivityGroup;
use App\Models\Fu\ActivityLeader;
use App\Models\Fu\Area;
use App\Models\Fu\User;
use App\Models\Fu\Subject;
use App\Models\Fu\Department;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Fu\ElectiveGroup;
use App\Models\Fu\ElectiveSubject;
use App\Models\Fu\Group;
use App\Models\Fu\GroupMember;
use App\Models\Fu\Room;
use App\Models\Fu\Service;
use App\Models\Fu\Slot;
use App\Models\SessionType;
use App\Models\SystemLog;
use App\Models\T7\SyllabusPlan;
use App\Utils\ResponseBuilder;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class ScheduleRepository extends BaseRepository
{
    public function getModel()
    {
        return User::class;
    }

    public function indexDataMakeSchedule($request)
    {
        $term_id = $request->get('term_id', null);
        $department_id = $request->get('department_id', null);
        // $group_id = $request->get('group_id', null);
        $term = Lib::getTermDetails();
        $terms = Term::where('is_locked', 0)->orderBy('id', 'desc')->get();
        $departments = Department::select(['id', 'department_name'])->get();
        $groups = Group::select(['id', 'group_name'])->where('pterm_id', $term_id)->where('department_id', $department_id)->get();

        return $this->view('schedule.export', [
            'term' => $term,
            'terms' => $terms,
            'departments' => $departments,
            'groups' => $groups,
        ]);
    }

    public function exportDataMakeSchedule($request = null, $type)
    {
        ini_set('max_execution_time', -1);
        switch (($type ?? 'Cur')) {
            case 'Cur':
                $header = [
                    'ID', 'Tên khung (VN)', 'Tên khung (EN)', 'Khoa', 'Ngành', 'Chuyên ngành', 'Chuyên ngành hẹp', 'Số kỳ',
                    'Tổng số tín chỉ', 'Tổng số môn học', 'Tổng số sinh viên'
                ];
                $datas = CurriCulum::select([
                    'curriculum.id',
                    'curriculum.name',
                    'curriculum.name_en',
                    'curriculum.khoa',
                    'curriculum.nganh',
                    'curriculum.chuyen_nganh',
                    'curriculum.noi_dung',
                    DB::raw('curriculum.number_of_period'),
                    DB::raw('COALESCE(SUM(period_subject.number_of_credit), 0) as total_of_credit'),
                    DB::raw('COUNT(period_subject.id) as total_of_subject'),
                    DB::raw('(SELECT COUNT(*) FROM user WHERE user.curriculum_id = curriculum.id) as total_of_student')
                ])
                ->leftJoin('period_subject', 'curriculum.id', '=', 'period_subject.curriculum_id')
                ->groupBy(
                    'period_subject.curriculum_id',
                )
                ->orderBy('curriculum.id', 'ASC')
                ->get()->toArray();

                self::array_to_csv_download(
                    $header,
                    $datas,
                    "Cur.csv"
                );

                break;
            case 'Cur_Sub':
                $header = [
                    'ID khung đào tạo', 'Tên khung đào tạo', 'Mã khung đào tạo', 'Ngành', 'Chuyên ngành', 'Chuyên ngành hẹp', 'ID môn học', 'Mã môn học', 'Tên môn học', 'Mã chuyển đổi', 'Số tín chỉ', 'Học kỳ'
                ];
                $datas = CurriCulum::select([
                        'period.curriculum_id',
                        'curriculum.name',
                        'curriculum.brand_code',
                        'curriculum.nganh',
                        'curriculum.chuyen_nganh',
                        'curriculum.noi_dung',
                        'period_subject.subject_id',
                        'period_subject.subject_code',
                        'period_subject.subject_name',
                        'period_subject.skill_code',
                        'period_subject.number_of_credit',
                        'period.period_name',
                    ])
                    ->join('period', 'curriculum.id', '=', 'period.curriculum_id')
                    ->join('period_subject', 'period.id', '=', 'period_subject.period_id')
                    ->orderBy('period.curriculum_id', 'DESC')
                    ->orderBy('period.ordering')
                    ->get()->toArray();

                self::array_to_csv_download(
                    $header,
                    $datas,
                    "Cur_Sub.csv"
                );

                break;
            case 'Stud_Class':
                $header = [
                    'ID lớp', 'Tên lớp', 'Ngày bắt đầu', 'Ngày kết thúc', 'Tên học kỳ', 'Giáo viên phụ trách', 'ID khung đào tạo', 'Tên khung đào tạo', 'Mã sinh viên', 'Họ và tên'
                ];
                $lastTerm = Term::whereRaw('startday <= CURRENT_DATE')->orderBy('id', 'DESC')->first();
                $datas = Group::select([
                        'list_group.id as group_id',
                        'list_group.group_name',
                        'list_group.start_date',
                        'list_group.end_date',
                        'list_group.pterm_name',
                        'list_group.teacher',
                        'list_group.syllabus_id',
                        'grade_syllabus.syllabus_name',
                        'user.user_code',
                        DB::raw("CONCAT(user.user_givenname, ' ', user.user_middlename, ' ', user.user_surname) as user_name")

                    ])
                    ->join('group_member', 'list_group.id', '=', 'group_member.groupid')
                    ->join('user', 'user.user_code', '=', 'group_member.user_code')
                    ->join('grade_syllabus', 'list_group.syllabus_id', '=', 'grade_syllabus.id')
                    ->where('list_group.pterm_id', $lastTerm->id)
                    ->orderBy('list_group.id', 'DESC')
                    ->get()->toArray();

                self::array_to_csv_download($header, $datas, "Stud_Class.csv");
                break;
            case 'Stud_List': // done
                $header = ['MSSV', 'Họ & tên', 'ID khung đào tạo', 'Tên khung đào tạo', 'Mã ngành', 'Tên ngành', 'Kỳ đang học'];
                $datas = User::select([
                        'user.user_code',
                        DB::raw("CONCAT(user.user_givenname, ' ', user.user_middlename, ' ', user.user_surname) as user_name"),
                        'curriculum.id as curriculum_id',
                        'curriculum.name as curriculum_name',
                        'curriculum.brand_code',
                        'curriculum.nganh',
                        'user.kithu',
                        
                    ])
                    ->join('curriculum', 'user.curriculum_id', '=', 'curriculum.id')
                    ->where('user.user_level', 3)
                    ->whereIn('user.study_status', [1, 3, 5])
                    ->orderBy('user.user_code', 'DESC')
                    ->orderBy('user.curriculum_id', 'DESC')
                    ->get()->toArray();
                self::array_to_csv_download(
                    $header,
                    $datas,
                    "Stud_List.csv"
                );
                break;
            case 'Sub_Dept': // done
                $header = ['Mã môn học', 'Tên môn học', 'Bộ môn'];
                $datas = Subject::select([
                        'subject.subject_code',
                        'subject.subject_name',
                        'department.department_name'
                    ])
                    ->leftJoin('department', 'department.id', '=', 'subject.department_id')
                    ->get()->toArray();

                self::array_to_csv_download(
                    $header,
                    $datas,
                    "Sub_Dept.csv"
                );
                break;
            case 'Room_Nomal': // done
                $header = ['ID', 'Tên phòng học', 'Loại phòng học', 'Khu vực'];
                // $datas = ['room_id', 'room_name', 'room_type_name', 'area_name'];

                $datas = Room::select([
                        'room.id as room_id', 
                        'room.room_name', 
                        'room_type.name as room_type_name', 
                        'area.area_name'
                    ])
                    ->join('area', 'area.id', '=', 'room.area_id')
                    ->join('room_type', 'room_type.id', '=', 'room.room_type')
                    ->where('room_type.code', '=', 'nomal')
                    ->where('room.valid_from', '<=', Carbon::now())
                    ->where('room.is_deleted', 0)
                    ->get()->toArray();

                self::array_to_csv_download(
                    $header,
                    $datas,
                    "Room_Nomal.csv"
                );

                break;
            case 'Room_On': // done
                $header = ['ID', 'Tên phòng học', 'Loại phòng học', 'Khu vực'];
                // $datas = ['room_id', 'room_name', 'room_type_name', 'area_name'];

                $datas = Room::select([
                        'room.id as room_id', 
                        'room.room_name', 
                        'room_type.name as room_type_name', 
                        'area.area_name'
                    ])
                    ->join('area', 'area.id', '=', 'room.area_id')
                    ->join('room_type', 'room_type.id', '=', 'room.room_type')
                    ->where('room_type.code', '=', 'onl')
                    ->where('room.valid_from', '<=', Carbon::now())
                    ->where('room.is_deleted', 0)
                    ->get()->toArray();

                self::array_to_csv_download(
                    $header,
                    $datas,
                    "Room_On.csv"
                );
                break;
                case 'Room_Lab': // done
                    $header = ['ID', 'Tên phòng học', 'Loại phòng học', 'Khu vực'];
                    // $datas = ['room_id', 'room_name', 'room_type_name', 'area_name'];
    
                    $datas = Room::select([
                            'room.id as room_id', 
                            'room.room_name', 
                            'room_type.name as room_type_name', 
                            'area.area_name'
                        ])
                        ->join('area', 'area.id', '=', 'room.area_id')
                        ->join('room_type', 'room_type.id', '=', 'room.room_type')
                        ->where('room_type.code', '=', 'lab')
                        ->where('room.valid_from', '<=', Carbon::now())
                        ->where('room.is_deleted', 0)
                        ->get()->toArray();
    
                    self::array_to_csv_download(
                        $header,
                        $datas,
                        "Room_Lab.csv"
                    );
                    break;            
                default:
                    $header = ['SubjectCode'];
                    $datas = Subject::getListSubjectOnline(true);

                    self::array_to_csv_download(
                        $header,
                        $datas,
                        "Sub_On.csv"
                    );
                    break;
        }
        // dd($request);
    }

    public static function array_to_csv_download($header, $datas, $filename = "export.csv", $delimiter = ",")
    {
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '";');

        // Ghi BOM để Excel hiểu là UTF-8
        echo "\xEF\xBB\xBF";

        if (count($header) == 1) {
            $datas = array_map(function ($a) {
                return [$a];
            }, $datas);
        }

        $f = fopen('php://output', 'w');
        fputcsv($f, $header, $delimiter);
        foreach ($datas as $line) {
            fputcsv($f, $line, $delimiter);
        }
        fclose($f);
    }


    public function CurriCulumList(int $per_page = 1, $filter = [])
    {
        $education_systems = $this->getEducationSystem();

        foreach ($education_systems as $key => $value) {
            $education_systems[$value['code']] = $value['name'];
            unset($education_systems[$key]);
        }

        $resultOfCurriculums = CurriCulum::selectRaw(
            'curriculum.id,
             curriculum.name,
             curriculum.name_en,
             curriculum.khoa,
             curriculum.nganh,
             curriculum.chuyen_nganh,
             curriculum.noi_dung,
             COALESCE(SUM(period_subject.number_of_credit), 0) as total_of_credit,
             COUNT(period_subject.id) as total_of_subject,
             (SELECT COUNT(*) FROM user WHERE user.curriculum_id = curriculum.id) as total_of_student,
             brand.education_system'
        )
            ->leftJoin('period_subject', 'curriculum.id', '=', 'period_subject.curriculum_id')
            ->leftJoin('brand', 'curriculum.brand_code', '=', 'brand.code');

        // Các bộ lọc
        if (isset($filter['curriculum_name'])) {
            $resultOfCurriculums->where('curriculum.name', 'LIKE', "%" . $filter['curriculum_name'] .  "%");
        }

        if (isset($filter['nganh'])) {
            $resultOfCurriculums->where('curriculum.nganh', $filter['nganh']);
        }

        if (isset($filter['chuyen_nganh'])) {
            $resultOfCurriculums->where('curriculum.chuyen_nganh', $filter['chuyen_nganh']);
        }

        // Phải groupBy tất cả các cột không aggregate
        $resultOfCurriculums = $resultOfCurriculums
            ->groupBy(
                'curriculum.id',
                'curriculum.name',
                'curriculum.name_en',
                'curriculum.khoa',
                'curriculum.nganh',
                'curriculum.chuyen_nganh',
                'curriculum.noi_dung',
            )
            ->orderBy('curriculum.id', 'DESC')
            ->paginate($per_page);
        $resultOfCurriculums->getCollection()->map(function ($item) use ($education_systems) {
            $item->education_system_name = $education_systems[$item->education_system];
            return $item;
        });

        return $resultOfCurriculums;
    }

    public function numberOfStudentWithoutClass()
    {
        return User::where('curriculum_id', '<=', 0)->where('user_level', 3)->count();
        // SELECT Count(*) from user where curriculum_id<=0 and user_level=3
    }

    public function curriculumPeriod(int $c_id)
    {
        $resultOfPeriod = Period::where('curriculum_id', $c_id)->with([
            'period_subject' => function ($query) {
                $query->select([
                    'period_subject.id', 
                    'period_subject.period_id', 
                    'period_subject.subject_id', 
                    'period_subject.subject_name', 
                    'period_subject.skill_code', 
                    'period_subject.subject_code', 
                    'fee_subject.tuition_fee', 
                    'fee_subject.relearn_fee', 
                    'fee_subject.retest_fee',
                    'period_subject.number_of_credit'
                ]);
                $query->leftJoin('fee_subject',function ($join) {
                    $join->on('fee_subject.subject_id', '=', 'period_subject.subject_id');
                    $join->on('fee_subject.curriculum_id', '=', 'period_subject.curriculum_id');
                });
            }
        ])->get(['id', 'curriculum_id', 'period_name']);
        return $resultOfPeriod;
    }

    public function curriculumStudent(int $c_id, $per_page = 10, $user_code = null)
    {
        $resultListOfStudent = User::where('curriculum_id', $c_id)->where('user_level', 3);
        if (isset($user_code) && $user_code != '' && $user_code != null) {
            $resultListOfStudent->where('user_code', 'LIKE', '%' . $user_code . '%');
        }
        return $resultListOfStudent->paginate(
            intval($per_page),
            [
                'id',
                'user_login',
                'user_code',
                'user_givenname',
                'user_middlename',
                'user_surname',
                'user_email',
                'user_level',
                'user_DOB',
                'grade_create',
                'study_status',
                'study_status_code',
                'kithu',
                'brand_name',
            ]
        );
    }

    public function curriculumDetail(int $id)
    {
        $curriculum = Curriculum::find($id);
        return ResponseBuilder::success([
            'curriculum' => $curriculum,
            'education_systems' => $this->getEducationSystem()
        ]);
    }

    public function listChuyenNganh(string $brand_code)
    {
        $query = Curriculum::where('brand_code', $brand_code);
        if ($brand = Brand::where('code', $brand_code)->first(['code', 'major', 'id'])) {
            $query->orWhere('nganh', $brand->major);
        }
        return $query->groupBy('chuyen_nganh')->get(['chuyen_nganh', 'brand_code', 'id']);
    }

    public function curriculumAdd($attributes = [])
    {
        $curr = Curriculum::create($attributes);
        if ($curr) {
            return $curr;
        }
        return false;
    }

    public function curriculumEdit($attributes = [], $id)
    {
        $curr = Curriculum::where('id', $id)->update($attributes);
        if ($curr) {
            return $curr;
        }
        return false;
    }

    public function electiveGroupAdd($request)
    {
        try {
            $elective_group = ElectiveGroup::create([
                "name" => $request->name,
                "curriculum_id" => $request->curriculum_id,
                "status" => $request->status,
                "ki_thu" => $request->ki_thu,
                "note" => $request->note
            ]);

            $elective_groups = $this->getElectiveGroupsInCurriculum($request->curriculum_id);
            return response(['status' => 'success', 'new_elective_group' => $elective_group, 'elective_groups' => $elective_groups], 200);
        } catch (\Exception $e) {
            Log::error('error_create_elective_group: ' . $e->getMessage());
            return response(['status' => 'false', 'message' => $e->getMessage()], 500);
        }
    }

    public function electiveGroupEdit($attributes = [], $elective_id)
    {
        DB::beginTransaction();
        try {
            $elective = ElectiveGroup::where('id', $elective_id)->first();
            $elective->update($attributes['elective']);
            $cur_id = $attributes['elective']['curriculum_id'];
            $ki_thu = $attributes['elective']['ki_thu'];
            if ($elective) {
                $subjectPeriod = Subject::whereIn(
                    'id',
                    PeriodSubject::whereIn(
                        'period_id',
                        Period::where('curriculum_id', $cur_id)
                            ->where('ordering', $ki_thu)
                            ->get(['id'])
                            ->toArray()
                    )->get(['subject_id'])->toArray()
                )->get('id')->toArray();

                //DB::select("SELECT subject_id FROM period_subject WHERE period_subject.period_id IN (SELECT id FROM `period` WHERE `curriculum_id` = '3' AND `ordering` = '5')"))
                //->get(['id']));
                $allElectiveInGroup = ElectiveSubject::where('elective_group_id', $elective_id)->get(['subject_id'])->toArray();
                $subjects = Subject::whereIn('id', $attributes['list_subjects'])->get(['*'])->keyBy('id')->toArray();
                foreach ($allElectiveInGroup as $key => $electiveSubjectId) {
                    if (!in_array($electiveSubjectId, $attributes['list_subjects'])) {
                        ElectiveSubject::where('subject_id', $electiveSubjectId)->where('elective_group_id',  $elective->id)->delete();
                    }
                }
                foreach ($attributes['list_subjects'] as $key => $subjectId) {
                    if (in_array($subjectId, $allElectiveInGroup)) {
                        continue;
                    } else {
                        ElectiveSubject::create([
                            'elective_group_id' => $elective->id,
                            'subject_id' => $subjects[$subjectId]['id'],
                            'skill_code' => $subjects[$subjectId]['skill_code'],
                            'subject_code' => $subjects[$subjectId]['subject_code'],
                            'subject_name' => $subjects[$subjectId]['subject_name'],
                            'main_subject' => (in_array($subjects[$subjectId]['id'], $subjectPeriod)) ? 1 : 0,
                            'note' => ''
                        ]);
                    }
                }
            }
            DB::commit();
            return $elective;
        } catch (\Throwable $e) {
            DB::rollback();
            return $e;
        }
    }

    public function getElectiveGroupsInCurriculum($curriculum_id)
    {
        $elective_groups = ElectiveGroup::select([
            '*',
            DB::raw('
            CASE
                WHEN status = 0 THEN "Chưa kích hoạt"
                WHEN status = 1 THEN "Đã kích hoạt"
                ELSE "Chưa kích hoạt"
            END as group_status
            ')
        ])->where("curriculum_id", $curriculum_id)
            ->orderBy('id', 'DESC')->get()->toArray();
        $elective_group_data = [];
        foreach ($elective_groups as $elective) {
            $list_subject = ElectiveSubject::where('elective_group_id', $elective['id'])->where('subject_id', '!=', null)->get()->toArray();
            $list_subject_id = array_map(function ($subject) {
                return $subject['subject_id'];
            }, $list_subject);

            $elective_group_data[$elective['id']] = [
                "elective_group_data" => $elective,
                "list_subjects" => $list_subject_id,
                "list_subject_detail" => $list_subject
            ];
        }
        return response(['elective_group_data' => $elective_group_data], 200);
    }

    public function getElectiveSubject($request)
    {
        $list_elective_subject = ElectiveSubject::where('elective_group_id', $request->elective_id)->get()->toArray();
        return response(['list_elective_subject' => $list_elective_subject], 200);
    }

    public function PeriodAdd($request)
    {
        DB::beginTransaction();
        try {
            $rules = [
                'curriculum_id' => 'required',
                'period_name' => 'required',
                'ordering' => 'required',
                'number_of_subject' => 'required',
                'fee_amount' => 'required',
            ];

            $messages = [
                'curriculum_id.required' => 'Mã khung không được để trống',
                'period_name.required' => 'Tên kỳ không được để trống',
                'ordering.required' => 'Thứ tự không được để trống',
                'number_of_subject.required' => 'Tổng số môn không được để trống',
                'fee_amount.required' => 'Học phí không được để trống',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                // Chuyển đổi lỗi thành một chuỗi đơn giản
                $errorMessages = [];
                foreach ($validator->errors()->all() as $error) {
                    $errorMessages[] = $error;
                }
                $errorString = implode("\n", $errorMessages);
                return ResponseBuilder::Fail($errorString, null, 422);
            }

            $curriculum_id = $request->curriculum_id; // ID khung
            $period_name = $request->period_name; // Tên kỳ
            $period_description = $request->period_description; // Mô tả
            $ordering = $request->ordering; // Thứ tự
            $number_of_subject = $request->number_of_subject;  // Tổng số môn
            $fee_amount = $request->fee_amount; // Học phí
            $updated_by = auth()->user()->user_login;
            $created_date = Carbon::now()->toDateString();
            $checkPhaseExist = Period::where('curriculum_id', $curriculum_id)->where('ordering', $ordering)->first();
            if ($checkPhaseExist) {
                return ResponseBuilder::Fail("Kỳ thứ $ordering đã tồn tại. Vui lòng kiểm tra lại.");
            }
            $period = Period::create([
                'curriculum_id' => $curriculum_id,
                'period_name' => $period_name,
                'period_description' => $period_description,
                'ordering' => $ordering,
                'number_of_subject' => $number_of_subject,
                'fee_amount' => $fee_amount,
                'updated_by' => $updated_by,
                'created_date' => $created_date
            ]);
            ActionLog::create([
                'object' => 'period',
                'auth' => auth()->user()->user_login,
                'action' => 'create',
                'description' => "Tài khoản " . auth()->user()->user_login . " tạo mới kỳ $ordering tại khung $curriculum_id",
                'object_id' => $period->id,
                'data_changed' => json_encode([
                    'ordering' => $ordering,
                    'number_of_subject' => $number_of_subject,
                    'fee_amount' => $fee_amount,
                    'updated_by' => $updated_by,
                    'created_date' => $created_date
                ]),
                'ip' => $request->getClientIp(),
            ]);
            DB::commit();
            return ResponseBuilder::Success($period);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e);
            return ResponseBuilder::Fail($e->getMessage());
        }
    }

    public function PeriodEdit($attributes = [])
    {
        DB::beginTransaction();
        try {
            $period = Period::where('id', $attributes['id'])->first();
            if (!$period) {
                return [
                    "status" => 'error',
                    "message" => "Kỳ không tồn tại. Vui lòng kiểm tra lại."
                ];
            }
            $period->update($attributes);
            DB::commit();
            return [
                "status" => 'success',
                "message" => "Kỳ {$attributes['ordering']} đã được cập nhật thành công."
            ];
        } catch (\Exception $e) {
            return $e;
        }
    }

    public function SubjectPeriodAdd($attributes = [])
    {
        DB::beginTransaction();
        $result = [];
        try {
            $listSubject = $attributes['list_subject'];
            $curriculum = CurriCulum::where('id', $attributes['curriculum_id'])->first();
            $period = Period::where('id', $attributes['period_id'])->first();
            $listAdded = [];
            if ($curriculum && $period) {
                foreach ($listSubject as $key => $value) {
                    $subject = Subject::where('id', $value['subject_id'])->first();
                    if ($subject) {
                        if ($checkExist = PeriodSubject::where('period_id', $period->id)
                            ->where('curriculum_id', $attributes['curriculum_id'])
                            ->where('subject_id', $value['subject_id'])->first()
                        ) {
                            $listAdded[] = $value['subject_id'];
                            continue;
                        }
                        $listAdded[] = $value['subject_id'];
                        $result[] = PeriodSubject::create([
                            'period_id' => $period->id,
                            'subject_id' => $value['subject_id'],
                            'subject_name' => $subject->subject_name,
                            'is_compulsory' => 0,
                            'number_of_credit' => $subject->num_of_credit,
                            'skill_code' => $subject->skill_code,
                            'in_result' => 0,
                            'replacement_skill_code' => "",
                            'replacement_subject_code' => "",
                            'replacement_subject' => "",
                            'max_attempt' => 0,
                            'fee_first_time' => $subject->fee_first_time,
                            'fee_next_time' => $subject->fee_next_time,
                            'curriculum_id' => $curriculum->id,
                            'curriculum_name' => $curriculum->name,
                            'period_name' => $period->period_name,
                            'prerequisite_subject_code' => "",
                            'prerequisite_skill_code' => "",
                            'prerequisite_skill_code_attend' => "",
                            'prerequisite_subject_code_attend' => "",
                            'subject_code' => $subject->subject_code,
                        ]);
                        $curriculum->version = $curriculum->version + 1;
                        $curriculum->save();
                        ActionLog::create([
                            'object' => 'period_subject',
                            'auth' => auth()->user()->user_login,
                            'action' => 'create',
                            'description' => "Tài khoản " . auth()->user()->user_login . " tạo mới môn học $subject->subject_name tại khung $curriculum->id",
                            'object_id' => $period->id,
                            'data_changed' => json_encode([
                                'subject_id' => $subject->id,
                                'subject_name' => $subject->subject_name,
                                'subject_code' => $subject->subject_code,
                                'skill_code' => $subject->skill_code,
                                'number_of_credit' => $subject->num_of_credit,
                                'fee_first_time' => $subject->fee_first_time,
                                'fee_next_time' => $subject->fee_next_time,
                                'curriculum_id' => $curriculum->id,
                                'curriculum_name' => $curriculum->name,
                                'period_name' => $period->period_name,
                                'prerequisite_subject_code' => "",
                                'prerequisite_skill_code' => "",
                                'prerequisite_skill_code_attend' => "",
                                'prerequisite_subject_code_attend' => "",
                                'subject_code' => $subject->subject_code,
                            ]),
                            'ip' => "",
                        ]);
                    } else continue;
                }
                PeriodSubject::where('period_id', $period->id)->where('curriculum_id', $curriculum->id)->whereNotIn('subject_id', $listAdded)->delete();
            }
            DB::commit();
            return $result;
        } catch (\Exception $e) {
            DB::rollBack();
            return $e;
        }
    }

    public function listStudentInCurriculum($curriculum, $study_status = null, $user_code = null)
    {
        try {
            $perPage = 8;
            $query = DB::table('user as u')
                ->leftJoin('curriculum as c', 'u.curriculum_id', '=', 'c.id')
                ->select(
                    'u.user_DOB',
                    'u.kithu',
                    'u.user_code',
                    'u.user_login',
                    'u.grade_create',
                    'u.user_surname',
                    'u.user_middlename',
                    'u.user_givenname',
                    'u.user_email',
                    'c.name as curriculum_name',
                    'c.id as curriculum_id',
                    'u.study_status',
                    'u.cmt',
                    'u.user_address',
                    'c.chuyen_nganh',
                    'c.noi_dung',
                    'c.khoa',
                    'u.gender'
                )
                ->where('u.user_level', 3);

            if ($curriculum == "0") {
                $query->where('u.curriculum_id', 0);
            } elseif ($curriculum !== "all") {
                $query->where('u.curriculum_id', $curriculum);
            }

            if ($user_code) {
                $query->where('u.user_code', $user_code);
            }

            if ($study_status) {
                $query->where('u.study_status', $study_status);
            }

            $data = $query->orderBy('u.user_code', 'ASC')->paginate($perPage);
            return ResponseBuilder::Success($data);
        } catch (\Throwable $th) {
            Log::error($th);
            return ResponseBuilder::Fail("Có lỗi xảy ra!", []);
        }
    }

    public function SubjectPeriodDelete($curriculum_id, $id)
    {
        if ($period = PeriodSubject::where('id', $id)->where('curriculum_id', $curriculum_id)->first()) {
            try {
                DB::beginTransaction();
                $period->delete();
                DB::commit();
                return true;
            } catch (\Exception $e) {
                DB::rollBack();
                return false;
            }
        }
    }

    /**
     * updateCurriculumStudent
     *
     * @param  int $curriculum_id
     * @param  array $student_list
     * @return int
     */
    public function updateCurriculumStudent($curriculum_id, $student_list)
    {
        try {
            DB::beginTransaction();
            $count = 0;
            $curriculum_id = (int) $curriculum_id;
            $curriculum = CurriCulum::where('id', $curriculum_id)->first();
            $brand = Brand::where('code', $curriculum->brand_code)->first();

            foreach ($student_list as $student_code) {
                $user = User::where('user_code', $student_code)->where('user_level', 3)->first();
                $user->curriculum_id = $curriculum_id;
                $user->brand_name = $brand->major;
                $user->save();
                $student_login = $user->user_login;
                $insert_student_subject = DB::insert(DB::raw("INSERT INTO  student_subject (student_login,subject_id,subject_code, period_id,temp,skill_code) select '$student_login',subject_id,subject_code, period_id,'1',skill_code from period_subject where curriculum_id='$curriculum_id' ON DUPLICATE KEY UPDATE update_time=update_time+1"));
                if (!$insert_student_subject) {
                    throw new \Exception("Lỗi khi thêm vào bảng student_subject $student_code $curriculum_id");
                }
                $update_student_subject_1 = 0;
                try {
                    $update_student_subject_1 = DB::update(DB::raw("Update student_subject a, (select max(val) as val,count(groupid) as dem, student_login,subject_id from t7_course_result where student_login='$student_login' group by student_login,subject_id) b set a.is_start=1, a.status=b.val, a.no_attemp=b.dem where a.student_login=b.student_login and a.subject_id=b.subject_id"));
                } catch (\Illuminate\Database\QueryException $ex) {
                    throw new \Exception("Lỗi khi cập nhật bảng student_subject 1 $student_code $curriculum_id");
                }
                try {
                    $update_student_subject_2 = DB::update(DB::raw("Update student_subject a, (select grade,val,student_login,subject_id from t7_course_result where student_login='$student_login') b set  a.grade=b.grade where a.student_login=b.student_login and a.subject_id=b.subject_id and a.status=b.val"));
                } catch (\Illuminate\Database\QueryException $ex) {
                    throw new \Exception("Lỗi khi cập nhật bảng student_subject 2 $student_code $curriculum_id");
                }
                // $this->genStudentFeeByCuriculum($student_login, $curriculum_id);
                $action = "ki_chuyen_nganh_hep";
                $actor = auth()->user()->user_login;
                $description = "Cập nhật kì thứ cho sinh viên $user->user_login chuyển đến ngành hẹp " . $curriculum->name . " (" . $curriculum->id . ")";
                $arr_insert = [
                    'object_name' => 'chuyen_nganh',
                    'actor' => $actor,
                    'log_time' => Carbon::now(),
                    'action' => $action,
                    'description' => $description,
                    'object_id' => $curriculum_id,
                    'brief' => $action,
                    'from_ip' => '10.2.1.26',
                    'relation_login' => $user->user_login,
                    'relation_id' => $curriculum_id,
                    'nganh_cu' => '',
                    'nganh_moi' => '',
                    'ky_chuyen_den' => 0,
                    'ky_thu_cu' => 0
                ];
                SystemLog::create($arr_insert);
                $count++;
            }
            DB::commit();
            return $count;
        } catch (\Throwable $th) {
            Log::error($th);
            DB::rollBack();
            return 0;
        }
    }

    private function genStudentFeeByCuriculum($student_login, $curriculum_id)
    {
        $curriculum_id = (int) $curriculum_id;
        try {
            $this->genFeeStoreCuriculum($student_login, $curriculum_id);
            $this->genFeeStorePeriod($student_login, $curriculum_id);
            $this->genFeeBook($student_login, $curriculum_id);
            $this->genFeeTerm($student_login, $curriculum_id);
        } catch (\Throwable $th) {
            Log::error($th);
            throw new \Exception("Lỗi khi tạo học phí cho sinh viên $student_login - $curriculum_id");
        }
    }

    private function genFeeStoreCuriculum($student_login, $curriculum_id)
    {
        try {
            $insert = DB::insert(DB::raw("insert into student_curriculum (curriculum_id, student_login, status, current_period_id) VALUES ('$curriculum_id', '$student_login', 1, 0) ON DUPLICATE KEY UPDATE status = 1"));
            if (!$insert) {
                throw new \Exception("Lỗi khi thêm mới student_curriculum genFeeStoreCuriculum");
            }
            try {
                $update = DB::update(DB::raw("update student_curriculum set status = 0 where student_login='$student_login' and curriculum_id != '$curriculum_id'"));
            } catch (\Illuminate\Database\QueryException $ex) {
                throw new \Exception("Lỗi khi cập nhật student_curriculum genFeeStoreCuriculum " . $ex->getMessage());
            }
        } catch (\Throwable $th) {
            Log::error($th);
            throw new \Exception('genFeeStoreCuriculum ' . $th->getLine() . ' - ' . $th->getMessage());
        }
    }

    function genFeeStorePeriod($student_login, $curriculum_id)
    {
        try {
            $insert = DB::insert(DB::raw("insert into student_period_fee (student_login, period_id, curriculum_id, ordering, period_name) select '$student_login', id, curriculum_id, ordering, period_name from period where curriculum_id='$curriculum_id' ON DUPLICATE KEY UPDATE status = 1"));
            if (!$insert) {
                throw new \Exception("Lỗi khi thêm mới student_period_fee genFeeStorePeriod");
            }
            try {
                $update = DB::update(DB::raw("update student_period_fee set status = 0 where student_login='$student_login' and curriculum_id != '$curriculum_id'"));
            } catch (\Illuminate\Database\QueryException $ex) {
                throw new \Exception("Lỗi khi cập nhật student_period_fee genFeeStorePeriod " . $ex->getMessage());
            }
        } catch (\Throwable $th) {
            Log::error("error genFeeStorePeriod: " - $th->getLine() -  $th->getMessage());
            throw new \Exception('genFeeStorePeriod ' . $th->getLine() . ' - ' . $th->getMessage());
        }
    }

    function genFeeBook($student_login, $curriculum_id)
    {
        try {
            $insert = DB::insert(DB::raw("insert into student_fee (student_login, curriculum_id, fee_type, period_id, fee_name, fee_amount, ordering) select '$student_login', '$curriculum_id', concat('BOOK','_',ordering),'BOOK', id, concat('BOOK_', period_name), book_fee, ordering from period where curriculum_id='$curriculum_id' ON DUPLICATE KEY UPDATE status = 1"));
            if (!$insert) {
                throw new \Exception("Lỗi khi thêm mới student_fee genFeeBook");
            }
        } catch (\Throwable $th) {
            Log::error("error genFeeBook: " - $th->getLine() -  $th->getMessage());
            throw new \Exception('genFeeBook ' . $th->getLine() . ' - ' . $th->getMessage());
        }
    }

    function genFeeTerm($student_login, $curriculum_id)
    {
        try {
            $insert = DB::insert(DB::raw("insert into student_fee (student_login, curriculum_id,fee_type, period_id, fee_name, fee_amount, ordering) select '$student_login', '$curriculum_id', concat('HK','_',ordering), 'HK', id, period_name, fee_amount, ordering from period where curriculum_id='$curriculum_id' ON DUPLICATE KEY UPDATE status = 1"));
            if (!$insert) {
                throw new \Exception("Lỗi khi thêm mới student_fee genFeeTerm");
            }
        } catch (\Throwable $th) {
            Log::error("error genFeeTerm: " - $th->getLine() -  $th->getMessage());
            throw new \Exception("error genFeeTerm: " - $th->getLine() -  $th->getMessage());
        }
    }

    public function getlistSubject($request)
    {
        try {
            // Lấy giá trị searchValue từ request
            $searchValue = $request->input('searchValue');

            // Bắt đầu truy vấn môn học
            $query = Subject::select(['id', 'subject_name', 'subject_code', 'skill_code', 'num_of_credit']);

            // Nếu có searchValue, thêm điều kiện tìm kiếm
            if (!empty($searchValue)) {
                $query->where(function ($q) use ($searchValue) {
                    $q->where('subject_name', 'like', '%' . $searchValue . '%')
                        ->orWhere('subject_code', 'like', '%' . $searchValue . '%')
                        ->orWhere('skill_code', 'like', '%' . $searchValue . '%');
                });
            }

            // Lấy danh sách môn học
            $list_subject = $query->get()->toArray();

            // Map theo ID và thêm trường ordering mặc định là null
            $list_subject_id = [];
            foreach ($list_subject as $subject) {
                $list_subject_id[$subject['id']] = $subject;
                $list_subject_id[$subject['id']]['ordering'] = null;
            }

            // Lấy danh sách môn học có trong khung chương trình
            $list_subject_curriculum = Period::select([
                    'period.ordering',
                    'period_subject.subject_id',
                    'period_subject.subject_code',
                    'period_subject.subject_name',
                ])
                ->leftJoin('period_subject', 'period.id', '=', 'period_subject.period_id')
                ->where('period.curriculum_id', $request->curriculum_id)
                ->orderBy('subject_id', 'DESC')
                ->get()
                ->toArray();

            // Gán giá trị ordering vào danh sách môn học nếu có
            foreach ($list_subject_curriculum as $subject) {
                if (isset($list_subject_id[$subject['subject_id']])) {
                    $list_subject_id[$subject['subject_id']]['ordering'] = $subject['ordering'];
                }
            }

            return response(['list_subject' => array_values($list_subject_id)], 200);
        } catch (\Throwable $th) {
            Log::error("Lỗi getlistSubject: " . $th->getLine() . ' - ' . $th->getMessage());
            return response(['message' => 'Đã xảy ra lỗi trong quá trình lấy danh sách môn học'], 500);
        }
    }


    public function updateElectiveSubjects($request)
    {
        try {
            $this->updateElectiveGroup($request);
            $list_subject = ElectiveSubject::where('elective_group_id', $request->elective_group_data['id'])->get('subject_id')->toArray();
            $elective_subjects_id = [];
            foreach ($list_subject as $key => $subject) {
                array_push($elective_subjects_id, $subject['subject_id']);
            }
            $subjects_add = array_values(array_diff($request->list_subjects, $elective_subjects_id));
            $subjects_added_detail = Subject::select('id', 'subject_code', 'skill_code', 'subject_name')->whereIn('id', $subjects_add)->get()->toArray();
            $subjects_dropped = array_values(array_diff($elective_subjects_id, $request->list_subjects));

            $subject_created = [];
            if (count($subjects_add) > 0) {
                foreach ($subjects_added_detail as $key => $subject_add) {
                    $period_subjects = Subject::whereIn(
                        'id',
                        PeriodSubject::whereIn(
                            'period_id',
                            Period::where('curriculum_id', $request->elective_group_data['curriculum_id'])
                                ->where('ordering', $request->elective_group_data['ki_thu'])
                                ->get(['id'])
                                ->toArray()
                        )->get(['subject_id'])->toArray()
                    )->get('id')->toArray();
                    $period_subject_id = [];
                    foreach ($period_subjects as $period_subject) {
                        array_push($period_subject_id, $period_subject['id']);
                    }
                    $electiveSubject = ElectiveSubject::create([
                        'elective_group_id' => $request->elective_group_data['id'],
                        'subject_id' => $subject_add['id'],
                        'skill_code' => $subject_add['skill_code'],
                        'subject_code' => $subject_add['subject_code'],
                        'subject_name' => $subject_add['subject_name'],
                        'main_subject' => (in_array($subject_add['id'], $period_subject_id)) ? 1 : 0,
                        'note' => ''
                    ]);

                    array_push($subject_created, $electiveSubject);
                }
            }
            if (count($subjects_dropped) > 0) {
                $subjects_dropped =  ElectiveSubject::where('elective_group_id', $request->elective_group_data['id'])->whereIn('subject_id', $subjects_dropped)->delete();
            }

            return response(['status' => 'success', 'subject_created' => $subject_created, 'subjects_dropped' => $subjects_dropped], 200);
        } catch (\Exception $e) {
            Log::error($e);
            return  response(['status' => 'error', 'mesage' => $e->getMessage()], 500);
        }
    }
    public function updateElectiveGroup($request)
    {
        try {
            $elective_group_data = $request->elective_group_data;
            ElectiveGroup::where('id', $elective_group_data['id'])->update([
                "name" => $elective_group_data['name'],
                "curriculum_id" => $elective_group_data['curriculum_id'],
                "status" => $elective_group_data['status'],
                "ki_thu" => $elective_group_data['ki_thu'],
                "note" => $elective_group_data['note']
            ]);
            return response(['status' => 'success'], 200);
        } catch (\Exception $e) {
            Log::error($e);
            return  response(['status' => 'error', 'mesage' => $e->getMessage()], 500);
        }
    }
    public function deleteElectiveGroup($request)
    {
        try {
            DB::beginTransaction();
            ElectiveSubject::where('elective_group_id', $request['id'])->delete();
            $elective_group = ElectiveGroup::where('id', $request['id'])->delete();
            DB::commit();
            return response(['status' => 'success', 'group_deleted' => $elective_group], 200);
        } catch (\Exception $e) {
            Log::error($e);
            DB::rollBack();
            return  response(['status' => 'error', 'mesage' => $e->getMessage()], 500);
        }
    }

    /**
     * Qủan lý đổi lịch học
     * @author dev
     * @since 18/06/2023
     * @version 1.0
     * 
     * @param Reqeust $request
     * @return View
     */
    function scheduleMangement($request)
    {
        $terms = Term::orderBy('id', 'DESC')->get();
        $departments = Department::orderBy('id', 'DESC')->get();
        $service = Service::where('name', 'chuyen-lich-hoc')
            ->first();
        if (!$service) {
            $service = new Service();
            $currentTerm = Term::whereRaw('startday <= CURRENT_DATE')
                ->whereRaw('endday >= CURRENT_DATE')
                ->first();

            $service->name = "chuyen-lich-hoc";
            $service->title = "Chuyển lịch học";
            $service->cost = 0;
            $service->type = 1;
            $service->start_day = now()->format('Y-m-d');
            $service->end_day = now()->format('Y-m-d');
            $service->term_id = $currentTerm->id;
            $service->term_name = $currentTerm->term_name;
            $service->save();
        }

        return $this->view('schedule.management-change.index', [
            'terms' => $terms,
            'departments' => $departments,
            'service' => $service
        ]);
    }


    /**
     * Cập nhập thởi gian đổi lịch học
     * 
     * @author dev
     * 
     * 
     */

    public function updateTimeChangeGroup($request)
    {
        $rules = [
            'service_name' => "required|exists:services,name"
        ];

        $messages = [
            'service_name.required' => 'Dữ liệu không hợp lệ',
            'service_name.exists' => 'Dữ liệu không hợp lệ',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            $mess = $validator->errors()->first();
            return ResponseBuilder::Fail($mess);
        }

        // Khởi tạo dữ liệu
        $service = Service::where('name', 'chuyen-lich-hoc')->first();

        if ($service) {
            if ($request->term_id) {
                $term = Term::find($request->term_id);
                $request->request->add(['term_name' => $term->term_name]);
            }

            $dataUpate = [
                'term_id' => $request->term_id,
                'start_day' => $request->start_day,
                'end_day' => $request->end_day,
            ];

            try {
                $service->update($dataUpate);
                return ResponseBuilder::Success(null, "Cập nhập thởi gian chuyển lịch thành công");
            } catch (\Exception $ex) {
                Log::error("[dev check] : Cập nhập thởi gian chuyển lịch lỗi");
                Log::error($ex);
                return ResponseBuilder::Fail($ex->getMessage());
            }
        }
    }

    public function deleteCurriculum($id)
    {
        if (!$id) {
            return ResponseBuilder::Fail("Không tìm thấy id khung chương trình!");
        }
        $query = User::where('user_level', 3)
            ->where('curriculum_id', $id);

        if ($query->exists()) {
            $countStudent = $query->count();
            return ResponseBuilder::Fail("Khóa không thể xóa, có $countStudent sinh viên trong khung");
        }
        try {
            DB::beginTransaction();
            CurriCulum::where('id', $id)->delete();
            PeriodSubject::where('curriculum_id', $id)->delete();
            Period::where('curriculum_id', $id)->delete();
            ActionLog::create([
                'object'        => 'curriculum',
                'auth'          => auth()->user()->user_login,
                'action'        => 'delete',
                'description'   => "Xóa khung chương trình học",
                'object_id'     => $id,
                'data_changed'  => "",
                'ip'            => request()->getClientIp(),
            ]);
            DB::commit();
            return ResponseBuilder::Success(null, "Xóa khung chương trình học thành công");
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error("--------- start err deleteCurriculum ---------");
            Log::error($th);
            Log::error("--------- end err deleteCurriculum ---------");
            return ResponseBuilder::Fail($th->getMessage());
        }
    }

    public function getGroupFilter($request) {
        $term_id = $request->term_id ?? null;
        $department_id = $request->department_id ?? null;

        $groups = Group::select([
            'id',
            'group_name',
            'psubject_code as subject_code',
        ])
        ->where('pterm_id', $term_id)
        ->where('department_id', $department_id)
        ->where('start_date', '>', now())
        ->whereNotNull('syllabus_id')
        ->orderBy('id', 'DESC')
        ->get();

        return ResponseBuilder::Success($groups, "Lấy danh sách nhóm thành công");
    }

    public function downloadTemplate($request) {
        try {
            $term_id = $request->term_id ?? null;
            $department_id = $request->department_id ?? null;
            $class_id = $request->class_id ?? "";
            $class = explode(',', $class_id);

            $groups = Group::where('pterm_id', $term_id)
                ->where('department_id', $department_id)
                // ->where('start_date', '<', now())
                ->when(count($class), function($query) use ($class) {
                    return $query->whereIn('id', $class);
                })->get();

            $data = [];
            foreach ($groups as $group) {
                $syllabus = SyllabusPlan::select([
                        't7_syllabus_plan.*',
                        'session_type.is_exam',
                    ])
                    ->leftJoin('session_type', 't7_syllabus_plan.session_type', '=', 'session_type.id')
                    ->where('syllabus_id', $group->syllabus_id)
                    ->where('session_type.is_exam', 0)
                    ->orderBy('course_session')
                    ->get();
                foreach ($syllabus as $item) {
                    if ($item->num_of_lessons == 0) {
                        continue;
                    }
                    for ($i = 1; $i <= $item->num_of_lessons; $i++) { 
                        $data[] = [
                            'id' => $group->id,
                            'group_name' => $group->group_name,
                            'subject' =>$group->psubject_code,
                            'course_session' => $item->course_session,
                            'description' => $item->description,
                            'date' => 'd/m/y',
                            'room' => '',
                            'slot' => '',
                            'lecture' => '',
                        ];
                    }
                }
            }
            
            return Excel::download(new ScheduleTemplateExport($data), 'schedule_template.xlsx');
        } catch (\Throwable $th) {
            Log::error($th);
            return ResponseBuilder::Fail("Lỗi khi lấy dữ liệu từ request");
        }
    }

    public function uploadFileExcel($request) {
        try {
            $rules = [
                'file' => 'required|mimes:xlsx|max:2048',
            ];

            $messages = [
                'file.required' => 'File không được để trống',
                'file.mimes' => 'File phải có định dạng xlsx',
                'file.max' => 'Kích thước file không được vượt quá 2MB',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return ResponseBuilder::Fail($validator->errors()->first(), null, 422);
            }

            $file = $request->file('file');

            $collection = $this->importDataFromFile($file);
            if(!$collection) {
                return redirect()->back()->with([
                   'status' => [
                        'type' => 'danger', 
                       'messages' => 'Không có dữ liệu để import'
                    ]
                ]);
            }
            $data = [];
            foreach ($collection as $key => $item) {
                $data[$item[0]][$item[3]][] = [
                    'id' => $item[0],
                    'group_name' => $item[1],
                    'subject_code' => $item[2],
                    'course_session' => $item[3],
                    'description' => $item[4],
                    'date' => $item[5],
                    'room' => $item[6],
                    'slot' => $item[7],
                    'lecture' => $item[8],
                    'valid' => 1,
                    'error' => ''
                ];
            }
            $validData = $this->checkValidData($data);
            return ResponseBuilder::Success($validData, "Dữ liệu đã được kiểm tra và xử lý thành công");
        } catch (\Throwable $th) {
            Log::error($th);
            return ResponseBuilder::Fail("Lỗi khi tải lên file excel");
        }
    }

    private function checkValidData($data)
    {
        try {
            foreach ($data as $key => &$class) {
                $group = Group::find($key);
                
                if (!$group) {
                    foreach ($class as &$lesson) {
                        foreach ($lesson as &$slot) {
                            $slot['valid'] = 0;
                            $slot['error'] = 'Lớp không tồn tại.';
                        }
                    }
                    continue;
                }
                
                if ($group->start_date < now()) {
                    foreach ($class as &$lesson) {
                        foreach ($lesson as &$slot) {
                            $slot['valid'] = 0;
                            $slot['error'] = 'Lớp đã bắt đầu, không thể thay đổi đổi lịch học.'; 
                        }
                    }
                    continue;
                }
                
                $term = Term::find($group->pterm_id);
                $subject = Subject::find($group->psubject_id);
                $syllabus_plan = SyllabusPlan::select([
                        't7_syllabus_plan.*',
                        'session_type.is_exam',
                    ])
                    ->leftJoin('session_type', 't7_syllabus_plan.session_type', '=', 'session_type.id')
                    ->where('t7_syllabus_plan.syllabus_id', $group->syllabus_id)
                    ->where('session_type.is_exam', 0) // Chỉ lấy các buổi học, không lấy buổi thi
                    ->groupBy('t7_syllabus_plan.course_session')
                    ->orderBy('t7_syllabus_plan.course_session', 'ASC')
                    ->get()->keyBy('course_session')->toArray();
                
                if (count($class) !== count($syllabus_plan)) {
                    foreach ($class as &$lesson) {
                        foreach ($lesson as &$slot) {
                            $slot['valid'] = 0;
                            $slot['error'] = 'Số buổi học xếp lịch không khớp với số buổi trong khung chương trình.';
                        }
                    }
                    continue;
                }
                foreach ($class as $course_session => &$lesson) {
                    if ($syllabus_plan[$course_session]['num_of_lessons'] !== count($lesson)) {
                        foreach ($lesson as &$slot) {
                            $slot['valid'] = 0;
                            $slot['error'] = 'Số tiết học đang không khớp với số tiết trong khung chương trình.';
                        }
                        continue;
                    }
                    
                    $room = $lesson[0]['room'];
                    $date = $lesson[0]['date'];
                    $lecture = $lesson[0]['lecture'];
                    $slots = [];

                    $checkRoom = Room::where('room_name', $room)->first();
                    
                    if (!$checkRoom) {
                        foreach ($lesson as &$slot) {
                            $slot['valid'] = 0;
                            $slot['error'] = 'Phòng học không tồn tại.';
                        }
                        continue;
                    }
                    
                    $area = Area::find($checkRoom->area_id);

                    foreach ($lesson as &$slot) {
                        $checkSlot = Slot::where('slot_id', $slot['slot'])->first();
                        if (!$checkSlot) {
                            foreach ($lesson as &$s) {
                                $s['valid'] = 0;
                                $s['error'] = "Tiết học " . $slot['slot'] . " không tồn tại.";
                            }
                            break;
                        }
                        
                        $sessionType = SessionType::where('session_type', $slot['description'])->first();
                        // Kiểm tra ngày tháng
                        if (empty($slot['date'])) {
                            $slot['valid'] = 0;
                            $slot['error'] = 'Ngày không được để trống';
                            continue;
                        }
                        if (empty($slot['room'])) {
                            $slot['valid'] = 0;
                            $slot['error'] = 'Phòng học không được để trống';
                            continue;
                        }
                        if (empty($slot['slot'])) {
                            $slot['valid'] = 0;
                            $slot['error'] = 'Tiết học không được để trống';
                            continue;
                        }
                        if (empty($slot['lecture'])) {
                            $slot['valid'] = 0;
                            $slot['error'] = 'Giảng viên không được để trống';
                            continue;
                        }
                        $checkLecture = User::where('user_login', $slot['lecture'])
                            ->where('user_level', '2')
                            ->first();
                        if (!$checkLecture) {
                            foreach ($lesson as &$s) {
                                $s['valid'] = 0;
                                $s['error'] = "Giảng viên " . $slot['lecture'] . " không tồn tại.";
                            }
                            break;
                        }
                        // Kiểm tra định dạng ngày tháng
                        if (!\DateTime::createFromFormat('d/m/Y', $slot['date'])) {
                            $slot['valid'] = 0;
                            $slot['error'] = 'Ngày không hợp lệ';
                            continue;
                        } 
                        if ($room !== $slot['room']) {
                            $slot['valid'] = 0;
                            $slot['error'] = 'Phòng học không được thay đổi trong cùng một buổi học.';
                            continue;
                        } 
                        if ($lecture !== $slot['lecture']) {
                            $slot['valid'] = 0;
                            $slot['error'] = 'Giảng viên không được thay đổi trong cùng một buổi học.';
                            continue;
                        }
                        if ($date !== $slot['date']) {
                            $slot['valid'] = 0;
                            $slot['error'] = 'Ngày không được thay đổi trong cùng một buổi học.';
                            continue;
                        }
                        
                        $slot['term_id'] = $term->id;
                        $slot['term_name'] = $term->term_name;
                        $slot['subject_id'] = $subject->id;
                        $slot['syllabus_id'] = $subject->syllabus_id;
                        $slot['subject_name'] = $subject->subject_name;
                        $slot['department_id'] = $subject->department_id;
                        $slot['short_subject_name'] = $subject->short_name;
                        $slot['room_id'] = $checkRoom->id;
                        $slot['body_id'] = $group->body_id;
                        $slot['session_type_id'] = $sessionType->id ?? null;
                        $slot['is_online'] = $sessionType->is_online ?? 0;
                        $slot['area_id'] = $area ? $area->id : null;
                        $slot['area_name'] = $area ? $area->area_name : null;
                        $slot['start_time'] = $checkSlot['slot_start'];
                        $slot['end_time']  = $checkSlot['slot_end'];

                        $slots[] = $slot['slot'];
                    }


                    if (!$this->isConsecutive($slots)) {
                        foreach ($lesson as &$slot) {
                            $slot['valid'] = 0;
                            $slot['error'] = 'Tiết học không liên tục hoặc có tiết học trùng lặp.';
                        }
                        continue;
                    }
                    try {
                        $day = Carbon::createFromFormat('d/m/Y', $slot['date'])->format('Y/m/d');
                    } catch (\Throwable $th) {
                        $slot['valid'] = 0;
                        $slot['error'] = 'Ngày không hợp lệ';
                        continue;
                    }
                    $checkBusyRoom = Activity::where('day', $day)
                        ->where('groupid', '!=', $group->id)
                        ->where('room_name', $room)
                        ->whereIn('slot', $slots)
                        ->exists();
                    if ($checkBusyRoom) {
                        foreach ($lesson as &$slot) {
                            $slot['valid'] = 0;
                            $slot['error'] = 'Phòng học đã có lịch trong khoảng thời gian này.';
                        }
                        continue;
                    }

                    $checkBusyLecture = Activity::where('day', $day)
                        ->where('leader_login', $slot['lecture'])
                        ->where('groupid', '!=', $group->id)
                        ->whereIn('slot', $slots)
                        ->exists();
                    if ($checkBusyLecture) {
                        foreach ($lesson as &$slot) {
                            $slot['valid'] = 0;
                            $slot['error'] = 'Giảng viên đã có lịch trong khoảng thời gian này.';
                        }
                        continue;
                    }
                }
            }
            return $data;
        } catch (\Throwable $th) {
            Log::error($th);
            throw new \Exception("Lỗi khi kiểm tra dữ liệu: " . $th->getMessage());
        }
    }

    public function isConsecutive($array) {
        if (empty($array)) return true;
        
        sort($array);
        $min = min($array);
        $max = max($array);
        
        // Kiểm tra: độ dài mảng = (max - min + 1) và không có phần tử trùng lặp
        return count($array) === ($max - $min + 1) && count($array) === count(array_unique($array));
    }

    public function postGroupSchedule($request) {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', '-1');

        $result = [];
        $postData = $request->data ?? [];
        try {
            foreach ($postData as $group_id => &$group) {
                $result[$group_id] = [
                    'group_id' => $group_id,
                    'flag' => false,
                    'updated' => 0,
                    'error' => null,
                ];
                
                $class = Group::find($group_id);
                if (!$class) {
                    $result[$group_id]['flag'] = true;
                    $result[$group_id]['updated'] = 0;
                    $result[$group_id]['error'] = "Lớp học #$group_id không tồn tại.";
                    continue;
                }
                
                if ($class->start_date < now()) {
                    $result[$group_id]['flag'] = true;
                    $result[$group_id]['updated'] = 0;
                    $result[$group_id]['error'] = "Lớp học $class->group_name ($class->id) đã bắt đầu, không thể thay đổi lịch học.";
                    continue;
                }

                $members = GroupMember::where('groupid', $group_id)->exists();
                if ($members) {
                    $result[$group_id]['flag'] = true;
                    $result[$group_id]['updated'] = 0;
                    $result[$group_id]['error'] = "Vui lòng rút toàn bộ sinh viên khỏi lớp học trước khi thay đổi lịch học.";
                    continue;
                }
                
                DB::beginTransaction();
                $oldActivityId = Activity::where('groupid', $group_id)->get()->pluck('id')->toArray();
                Activity::where('groupid', $group_id)->delete();
                ActivityGroup::where('groupid', $group_id)->delete();
                ActivityLeader::whereIn('activity_id', $oldActivityId)->delete();
                foreach ($group as $lesson) {
                    if ($result[$group_id]['flag']) {
                        DB::rollBack();
                        break;
                    }
                    foreach ($lesson as $key => $slot) {
                        if (!$slot["valid"]) {
                            $result[$group_id]['flag'] = true;
                            $result[$group_id]['updated'] = 0;
                            $result[$group_id]['error'] = "Dữ liệu xếp lịch của lớp $class->group_name ($class->id) chưa hợp lệ. Vui lòng kiểm tra lại.";
                            DB::rollBack();
                            break;
                        }
                        $day = Carbon::createFromFormat('d/m/Y', $slot["date"])->format('Y/m/d');
                        if (!$day) {
                            $result[$group_id]['flag'] = true;
                            $result[$group_id]['updated'] = 0;
                            $result[$group_id]['error'] = "Ngày " . $slot["date"] . " không hợp lệ cho lớp $class->group_name ($class->id). Vui lòng kiểm tra lại.";
                            DB::rollBack();
                            break;
                        }
        
                        $newActivity = Activity::create([
                            'day' => $day,
                            'slot' => $slot['slot'],
                            'room_id' => $slot['room_id'],
                            'room_name' => $slot['room'],
                            'groupid' => $slot['id'],
                            'group_name' => $slot['group_name'],
                            'course_slot' => $slot['course_session'],
                            'leader_login' => $slot['lecture'],
                            'lastmodifier_login' => auth()->user()->user_login,
                            'create_time' => now(),
                            'lastmodified_time' => now(),
                            'description' => $slot['description'],
                            'psubject_id' => $slot['subject_id'],
                            'psubject_name' => $slot['subject_name'],
                            'short_subject_name' => $slot['short_subject_name'] ?? "",
                            'psubject_code' => $slot['subject_code'],
                            'session_description' => $slot['description'],
                            'term_id' => $slot['term_id'],
                            'pterm_name' => $slot['term_name'],
                            'course_id' => $slot['body_id'],
                            'syllabus_id' => $slot['syllabus_id'],
                            'session_type' => $slot['session_type_id'],
                            'department_id' => $slot['department_id'],
                            'area_id' => $slot['area_id'],
                            'area_name' => $slot['area_name'],
                            'start_time' => $slot['start_time'],
                            'end_time' => $slot['start_time'],
                            'is_online' => $slot['is_online'],
                        ]);

                        if (!$newActivity) {
                            $result[$group_id]['flag'] = true;
                            $result[$group_id]['updated'] = 0;
                            $result[$group_id]['error'] = "Lỗi khi tạo hoạt động cho lớp học $class->group_name ($class->id).";
                            DB::rollBack();
                            break;
                        }
        
                        ActivityGroup::create([
                            'activity_id' => $newActivity->id,
                            'groupid' => $newActivity->groupid,
                            'term_id_cache' => $newActivity->term_id,
                            'group_name' => $newActivity->group_name,
                            'session_type_group' => $newActivity->session_type,
                        ]);
        
                        ActivityLeader::create([
                            'activity_id' => $newActivity->id,
                            'leader_login' => $newActivity->leader_login,
                        ]);
        
                        $result[$group_id]['updated'] += 1;
                    }
                }
                if (!$result[$group_id]['flag']) {
                    $infoActivity = Activity::select([
                        'groupid',
                        'room_id',
                        'leader_login',
                        DB::raw('max( `day` ) AS max'),
                        DB::raw('min( `day` ) AS min'),
                    ])
                    ->where('groupid', $group_id)
                    ->first();

                    $class->end_date = $infoActivity->max;
                    $class->start_date = $infoActivity->min;
                    $class->room_id = $infoActivity->room_id;
                    $class->teacher = $infoActivity->leader_login;
                    $class->save();
                    DB::commit();
                } 
            }
            $countSucess = 0;
            $error = [];
            foreach ($result as $key => $item) {
                if ($item['updated'] > 0) {
                    $countSucess += 1;
                }
                if ($item['error']) {
                    $error[] = $item['error'];
                };
            }
            return ResponseBuilder::Success([
                    'count_success' => $countSucess,
                    'errors' => $error,
                ], "Cập nhật lịch học thành công");
        } catch (\Throwable $th) {
            Log::error($th);
            DB::rollBack();
            return ResponseBuilder::Fail("Lỗi khi cập nhật lịch học: " . $th->getMessage(), null, 500);
        }
    }
}