<?php
namespace App\Repositories\Admin;

use Carbon\Carbon;
use App\Models\Brand;
use App\Models\Fu\User;
use App\Models\Transcript;
use App\Models\Dra\Period;
use App\Models\Dra\CurriCulum;
use App\Utils\ResponseBuilder;
use App\Models\TranscriptDetail;
use App\Imports\BaseModelImport;
use App\Models\Dra\PeriodSubject;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Repositories\BaseRepository;
use App\Models\Crm\AdministrativeClass;
use Illuminate\Support\Facades\Validator;
use App\Models\Crm\AdministrativeClassStudent;
use App\Exports\GradeBook\GradeBookAdministrativeClass;
use App\Exports\GradeBook\GradeBookExport;
use App\Models\Fu\Group;
use App\Models\Fu\GroupMember;
use App\Models\Fu\Term;
use App\Models\T7\CourseGrade;
use App\Models\T7\CourseResult;
use App\Models\T7\Grade;
use App\Models\T7\GradeGroup;
use App\Models\T7\GradeSyllabus;
use Illuminate\Support\Facades\Auth;
use stdClass;

class AdministrativeClassRepository extends BaseRepository
{
    public function getModel()
    {
        return AdministrativeClass::class;
    }

    public function getListAdministrativeClass($request)
    {
        try {
            $keyword = $request->search;
            $data = AdministrativeClass::select([
                'administrative_class.id',
                'administrative_class.code',
                'administrative_class.name',
                'administrative_class.curriculum_id',
                'administrative_class.brand_code',
                'administrative_class.grade_created',
                'administrative_class.num_of_student',
                'administrative_class.num_of_subject',
                'administrative_class.advisor_login as advisor',
                'administrative_class.created_at',
                'administrative_class.updated_at',
                'curriculum.name as curriculum_name',
                'curriculum.nganh',
                'curriculum.chuyen_nganh',
                'curriculum.noi_dung as chuyen_nganh_hep',
                'curriculum.number_of_period',
                DB::raw("CONCAT( user.user_surname, ' ', user.user_middlename, ' ', user.user_givenname ) AS advisor_name")
            ])
            ->with('subjects')
            ->with('students')
            ->leftJoin('curriculum', 'administrative_class.curriculum_id', '=', 'curriculum.id')
            ->leftJoin('user', 'administrative_class.advisor_login', '=', 'user.user_login')
            ->when($keyword, function ($query) use ($keyword) {
                return $query->where('administrative_class.code', 'like', "%$keyword%")
                ->orWhere('administrative_class.name', 'like', "%$keyword%");
            })
            ->paginate(9);
            return ResponseBuilder::Success($data);
        } catch (\Exception $ex) {
            Log::error($ex);
            return ResponseBuilder::Fail('Có lỗi xảy ra, vui lòng báo lại cán bộ IT');
        }
    }

    public function createAdministrativeClass($request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'code' => 'required|string|max:20|regex:/^[A-Za-z0-9]+$/u|unique:administrative_class,code',
                'name' => 'required|string|max:255',
                'curriculum_id' => 'required',
                'brand_code' => 'required',
                'advisor' => 'required',
                'grade_created' => 'required',
            ], [
                'code.required' => 'Mã lớp không được để trống',
                'code.max' => 'Mã lớp không được vượt quá 20 ký tự',
                'code.regex' => 'Mã lớp chỉ bao gồm chữ và số',
                'code.unique' => 'Mã lớp đã tồn tại',
                'name.required' => 'Tên không được để trống',
                'name.max' => 'Tên không được vượt quá 255 ký tự',
                'curriculum_id.required' => 'Khung đào tạo không được để trống',
                'brand_code.required' => 'Ngành không được để trống',
                'advisor.required' => 'Cố vấn học tập không được để trống',
                'grade_created.required' => 'Khoá nhập học không được để trống',
            ]);
            if ($validator->fails()) {
                return ResponseBuilder::Fail($validator->errors()->first());
            }
            $curriculum = CurriCulum::where('id', $request->curriculum_id)->where('brand_code', $request->brand_code)->first();
            if (!$curriculum) {
                return ResponseBuilder::Fail('Khung đào tạo không tồn tại');
            }
            $periodCurriculum =  Period::where('curriculum_id', $request->curriculum_id)->pluck('id')->toArray();
            $periodSubject = PeriodSubject::whereIn('period_id', $periodCurriculum)->get()->toArray();
            $now = Carbon::now()->toDateString();
            $newData = [
                'code' => $request->code,
                'name' => $request->name,
                'curriculum_id' => $request->curriculum_id,
                'brand_code' => $request->brand_code,
                'num_of_student' => 0,
                'num_of_subject' => count($periodSubject),
                'advisor_login' => $request->advisor,
                'grade_created' => $request->grade_created,
                'created_at' => $now,
                'updated_at' => $now,
                'created_by' => Auth::user()->user_login,
            ];
            $this->create($newData);
            return ResponseBuilder::Success($newData, 'Tạo lớp thành công');
        } catch (\Exception $ex) {
            Log::error($ex);
            return ResponseBuilder::Fail('Có lỗi xảy ra, vui lòng báo lại cán bộ IT');
        }
    }

    public function deleteAdministrativeClass($request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'code' => 'required',
            ], [
                'code.required' => 'Không tìm thấy lớp',
            ]);
            if ($validator->fails()) {
                return ResponseBuilder::Fail($validator->errors()->first());
            }
            $class = AdministrativeClass::where('code', $request->code)->first();
            if (!$class) {
                return ResponseBuilder::Fail('Không tìm thấy lớp.');
            }
            $members = AdministrativeClassStudent::where('class_id', $class->id)->count();
            if ($members > 0) {
                return ResponseBuilder::Fail('Lớp có sinh viên, vui lòng rút sinh viên trước khi xóa lớp');
            }
            $class->delete();
            $this->systemLog(
                'administrative_class',
                'delete',
                "Xóa lớp $class->code",
                Auth::user()->user_login,
                $class->id,
                null
            );
            return ResponseBuilder::Success(null, 'Xóa lớp thành công');
        } catch (\Exception $ex) {
            Log::error($ex);
            return ResponseBuilder::Fail('Có lỗi xảy ra, vui lòng báo lại cán bộ IT');
        }
    }

    public function importStudent($request)
    {
        try {
            $success = 0;
            $fail = 0;
            $validator = Validator::make($request->all(), [
                'class_id' => 'required',
                'file' => 'required|mimes:xlsx,xls',
            ], [
                'class_id.required' => 'Không tìm thấy lớp',
                'file.required' => 'File không được để trống',
                'file.mimes' => 'File phải là file excel',
            ]);
            if ($validator->fails()) {
                return ResponseBuilder::Fail($validator->errors()->first(), ['success' => 0, 'fail' => 0]);
            }

            // $status = config('status')->trang_thai_hoc;
            // $statusIds = array_column($status, 'id');
            $file = $request->file('file');
            $collection = Excel::toArray(new BaseModelImport, $file)[0];
            $list_student_code = array_column($collection, 'ma_sinh_vien');
            if (count($list_student_code) == 0) {
                return ResponseBuilder::Fail('File không có dữ liệu', ['success' => 0, 'fail' => 0]);
            }

            $students = User::whereIn('user_code', $list_student_code)
                ->where('user_level', '3')
                ->where(function ($query) {
                    $query->whereNull('administrative_class')
                    ->orWhere('administrative_class', '');
                })->get();

            $class = AdministrativeClass::find($request->class_id);
            if (!$class) {
                return ResponseBuilder::Fail('Không tìm thấy lớp.', ['success' => 0, 'fail' => 0]);
            }
            $brand = Brand::where('code', $class->brand_code)->first();
            $now = Carbon::now()->toDateString();
            $staff = Auth::user()->user_login;
            foreach ($students as $student) {
                $newData = [
                    'class_id' => $class->id,
                    'student_code' => $student->user_code,
                    'created_at' => $now,
                    'created_by' => $staff,
                ];
                $result = AdministrativeClassStudent::create($newData);
                // if (!in_array($student->study_status, $statusIds)) {
                //     $student->study_status = 1;
                //     $student->study_status_code = 'DH';
                // }
                $student->administrative_class = $class->code;
                $student->administrative_class_name = $class->name;
                // $student->brand_id = $brand->id;
                // $student->brand_code = $brand->code;
                // $student->brand_name = $brand->name;
                $student->save();
                $this->systemLog(
                    'administrative_class',
                    'add',
                    "Thêm sinh viên $student->user_code vào lớp $class->code",
                    $student->user_login,
                    $class->id,
                    $student->id
                );
                if ($result) {
                    $success++;
                }
            }

            if ($success > 0) {
                $countNumberStudent = AdministrativeClassStudent::where('class_id', $request->class_id)->count();
                $class->num_of_student = $countNumberStudent;
                $class->save();
            }
            $fail = count($collection) - $success;
            return ResponseBuilder::Success([
                'success' => $success,
                'fail' => $fail,
            ], 'Import sinh viên thành công!');
        } catch (\Exception $ex) {
            Log::error($ex);
            return ResponseBuilder::Fail('Có lỗi xảy ra, vui lòng báo lại cán bộ IT', ['success' => 0, 'fail' => 0]);
        }
    }

    public function deleteStudent($request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'student_code' => 'required',
                'class_id' => 'required',
            ], [
                'student_code.required' => 'Không tìm thấy mã sinh viên',
                'class_id.required' => 'Không tìm thấy lớp',
            ]);
            if ($validator->fails()) {
                return ResponseBuilder::Fail($validator->errors()->first());
            }

            $class = AdministrativeClass::find($request->class_id);
            if (!$class) {
                return ResponseBuilder::Fail('Không tìm thấy lớp.');
            }

            $student = User::where('user_code', $request->student_code)->where('user_level', '3')->first();
            if ($student->study_status_code != 'TN') {
                return ResponseBuilder::Fail('Vui lòng chuyển trạng thái học của sinh viên sang "Tạm nghỉ" trước khi rút sinh viên khỏi lớp.');
            }
            $class_member = AdministrativeClassStudent::where('class_id', $request->class_id)
                ->where('student_code', $request->student_code)
                ->first();
                
            if (!$class_member) {
                return ResponseBuilder::Fail('Không tìm thấy sinh viên.');
            }
            
            if($class_member->delete()){
                $countNumberStudent = AdministrativeClassStudent::where('class_id', $request->class_id)->count();
                $class->num_of_student = $countNumberStudent;
                $class->save();
                $student->administrative_class = null;
                $student->administrative_class_name = null;
                $student->curriculum_id = null;
                $student->brand_id = null;
                $student->brand_code = null;
                $student->brand_name = null;
                $student->save();
                $this->systemLog(
                    'administrative_class',
                    'delete',
                    "Xóa sinh viên $student->user_code khỏi lớp $class->code",
                    $student->user_login,
                    $class->id,
                    $student->id
                );
                return ResponseBuilder::Success([], 'Xóa sinh viên thành công');
            }

            return ResponseBuilder::Fail('Xóa sinh viên thất bại');
        } catch (\Exception $ex) {
            Log::error($ex);
            return ResponseBuilder::Fail('Có lỗi xảy ra, vui lòng báo lại cán bộ IT');
        }
    }

    public function exportGrades($request)
    {
        try {
            $mon_hoc_trong_khung = [];
            $class = AdministrativeClass::find($request->class_id);
            if (!$class) {
                return $this->redirectWithStatus('danger', 'Lỗi khi xuất file.', route('admin.administrative_class.index'));
            }

            $students = User::where('administrative_class', $class->code)->get();

            if ($request->type == 'bang_diem_theo_ky') {
                $term = Term::find($request->term_id);
                if (!$term) {
                    return $this->redirectWithStatus('danger', 'Lỗi khi xuất file.', route('admin.administrative_class.index'));
                }
                return $this->exportGradeByTerm($class, $term, $students, $mon_hoc_trong_khung);
            } elseif ($request->type == 'bang_diem_theo_nam') {
                $terms = Term::where('year', $request->year)->get();
                if (!$terms) {
                    return $this->redirectWithStatus('danger', 'Lỗi khi xuất file.', route('admin.administrative_class.index'));
                }
                return $this->exportGradeByYear($class, $terms, $students, $mon_hoc_trong_khung);
            } elseif ($request->type == 'bang_diem_theo_ki_thu') {
                $period = Period::where('id', $request->kithu)->where('curriculum_id', $class->curriculum_id)->first();
                if (!$period) {
                    return $this->redirectWithStatus('danger', 'Lỗi khi xuất file.', route('admin.administrative_class.index'));
                }
                return $this->exportGradeByPeriod($class, $period, $students, $mon_hoc_trong_khung);
            } elseif ($request->type == 'bang_diem_doi_soat') {
                return $this->exportFinalGrade($class, $students, $mon_hoc_trong_khung);
            } elseif ($request->type == 'bang_diem_theo_mon') {
                return $this->exportGradeBySubject($request->class_id, $request->subject_code);
            }

        } catch (\Exception $ex) {
            Log::error($ex);
            return $this->redirectWithStatus('danger', 'Lỗi khi xuất file.', route('admin.administrative_class.index'));
        }
    }

    private function exportGradeByTerm($class, $term, &$students, &$mon_hoc_trong_khung)
    {
        $curriculum = $class->curriculum_id;
        $studentCodes = $students->pluck('user_code')->toArray();
        $groups = Group::select('list_group.*', 'group_member.member_login')
            ->leftJoin('group_member', 'list_group.id', '=', 'group_member.groupid')
            ->where('list_group.pterm_id', $term->id)
            ->whereIn('group_member.member_login', $studentCodes)
            ->get();
        
        $subjectCodes = $groups->unique('psubject_code')->pluck('psubject_code')->toArray();

        $subjects = PeriodSubject::select([
                'period_subject.*', 
                'subject.num_of_theory', 
                'subject.num_of_practice',
            ])
            ->leftJoin('period', 'period_subject.period_id', '=', 'period.id')
            ->leftJoin('subject', 'period_subject.subject_id', '=', 'subject.id')
            ->where('period_subject.curriculum_id', $curriculum)
            ->whereIn('period_subject.subject_code', $subjectCodes)
            ->orderBy('period.ordering', 'asc')
            ->orderBy('period_subject.subject_code', 'asc')
            ->get();

        foreach ($subjects as $item) {
            $mon_hoc_trong_khung[$item->subject_code] = [
                'point' => null,
                'type' => null,
                'num_of_theory' => $item->num_of_theory,
                'num_of_practice' => $item->num_of_practice,
                'num_of_credit' => $item->number_of_credit,
                'subject_name' => $item->subject_name,
                'subject_code' => $item->subject_code,
                'skill_code' => $item->skill_code,
            ];
        }

        foreach ($students as $key => $item) {
            $item->dob_text = Carbon::createFromDate($item->user_DOB)->format('d/m/Y');
            $bang_diem = Transcript::where('user_login', $item->user_login)->first();
            if (!$bang_diem) {
                continue;
            }
            $bang_diem->details = TranscriptDetail::where('transcript_id', $bang_diem->id)
                ->whereIn('subject_code', $subjectCodes)
                ->get();
            $temp = $mon_hoc_trong_khung;
            $total_credit = 0;
            $total_point = 0;
            foreach ($bang_diem->details as $mon) {
                $subject_code = $mon->subject_code_pass ?? $mon->subject_code;
                $temp[$subject_code]['type'] = $mon->type;
                $temp[$subject_code]['point'] = $mon->point;
                $item->diem_mon = $temp;
                if ($mon->type == 2) {
                    // Loại bỏ môn miễn giảm
                    continue;
                }
                if ($mon->luot_hoc > 0 || $mon->status == 1) {
                    $total_credit += $mon->num_of_credit;
                    $total_point += $mon->point * $mon->num_of_credit;
                }
            }

            $item->diem_trung_binh = $total_credit > 0 ? $total_point / $total_credit : 0;
            $item->xep_loai_hoc_tap = $this->getRank($item->diem_trung_binh);
            $item->xep_loai_ren_luyen = "";
            $item->comment = "";
        }
        $view_name = 'excel.gradebook.administrative_class.gradebook_by_term';
        return Excel::download(new GradeBookAdministrativeClass($students, $mon_hoc_trong_khung, $class, $view_name, $term), "bang_diem_theo_ky_lop_" . $class->code . "_" . time() . ".xlsx");
    }

    private function exportGradeByYear($class, $terms, &$students, &$mon_hoc_trong_khung)
    {
        try {
            $year = $terms->first()->year;
            $curriculum = $class->curriculum_id;
            $studentCodes = $students->pluck('user_code')->toArray();
            $groups = Group::select('list_group.*', 'group_member.member_login')
                ->leftJoin('group_member', 'list_group.id', '=', 'group_member.groupid')
                ->where('list_group.pterm_id', $terms->pluck('id'))
                ->whereIn('group_member.member_login', $studentCodes)
                ->get();
    
            $subjectCodes = $groups->unique('psubject_code')->pluck('psubject_code')->toArray();
            $subjects = PeriodSubject::select([
                    'period_subject.*', 
                    'subject.num_of_theory', 
                    'subject.num_of_practice',
                ])
                ->leftJoin('period', 'period_subject.period_id', '=', 'period.id')
                ->leftJoin('subject', 'period_subject.subject_id', '=', 'subject.id')
                ->where('period_subject.curriculum_id', $curriculum)
                ->whereIn('period_subject.subject_code', $subjectCodes)
                ->orderBy('period.ordering', 'asc')
                ->orderBy('period_subject.subject_code', 'asc')
                ->get();
    
            foreach ($subjects as $item) {
                $mon_hoc_trong_khung[$item->subject_code] = [
                    'point' => null,
                    'type' => null,
                    'num_of_theory' => $item->num_of_theory,
                    'num_of_practice' => $item->num_of_practice,
                    'num_of_credit' => $item->number_of_credit,
                    'subject_name' => $item->subject_name,
                    'subject_code' => $item->subject_code,
                    'skill_code' => $item->skill_code,
                ];
            }
    
            foreach ($students as $key => $item) {
                $item->dob_text = Carbon::createFromDate($item->user_DOB)->format('d/m/Y');
                $bang_diem = Transcript::where('user_login', $item->user_login)->first();
                if (!$bang_diem) {
                    continue;
                }
                $bang_diem->details = TranscriptDetail::where('transcript_id', $bang_diem->id)
                    ->whereIn('subject_code', $subjectCodes)
                    ->get();
                $temp = $mon_hoc_trong_khung;
                $total_credit = 0;
                $total_point = 0;
                foreach ($bang_diem->details as $mon) {
                    $subject_code = $mon->subject_code_pass ?? $mon->subject_code;
                    $temp[$subject_code]['type'] = $mon->type;
                    $temp[$subject_code]['point'] = $mon->point;
                    $item->diem_mon = $temp;
                    if ($mon->type == 2) {
                        // Loại bỏ môn miễn giảm
                        continue;
                    }
                    if ($mon->luot_hoc > 0 || $mon->status == 1) {
                        $total_credit += $mon->num_of_credit;
                        $total_point += $mon->point * $mon->num_of_credit;
                    }
                }
                $item->diem_trung_binh = $total_credit > 0 ? $total_point / $total_credit : 0;
                $item->xep_loai_hoc_tap = $this->getRank($item->diem_trung_binh);
                $item->xep_loai_ren_luyen = "";
                $item->comment = "";
            }
            $view_name = 'excel.gradebook.administrative_class.gradebook_by_year';
            return Excel::download(new GradeBookAdministrativeClass($students, $mon_hoc_trong_khung, $class, $view_name, $terms->first()), "bang_diem_lop_" . $class->code . "_" . time() . ".xlsx");
        } catch (\Throwable $th) {
            Log::error($th);
            return $this->redirectWithStatus('danger', 'Lỗi khi xuất file.', route('admin.administrative_class.index'));
        }
    }

    private function exportGradeByPeriod($class, $period, &$students, &$mon_hoc_trong_khung)
    {
        try {
            $subjects = PeriodSubject::select([
                'period_subject.*', 
                'subject.num_of_theory', 
                'subject.num_of_practice',
            ])
            ->leftJoin('period', 'period_subject.period_id', '=', 'period.id')
            ->leftJoin('subject', 'period_subject.subject_id', '=', 'subject.id')
            ->where('period.id', $period->id)
            ->orderBy('period.ordering', 'asc')
            ->orderBy('period_subject.subject_code', 'asc')
            ->get();
            foreach ($subjects as $item) {
                $mon_hoc_trong_khung[$item->subject_code] = [
                    'point' => null,
                    'type' => null,
                    'num_of_theory' => $item->num_of_theory,
                    'num_of_practice' => $item->num_of_practice,
                    'num_of_credit' => $item->number_of_credit,
                    'subject_name' => $item->subject_name,
                    'subject_code' => $item->subject_code,
                    'skill_code' => $item->skill_code,
                ];
            }
    
            foreach ($students as &$item) {
                $item->dob_text = Carbon::createFromDate($item->user_DOB)->format('d/m/Y');
                $bang_diem = Transcript::where('user_login', $item->user_login)->first();
                if (!$bang_diem) {
                    continue;
                }
                $bang_diem->details = TranscriptDetail::where('transcript_id', $bang_diem->id)
                    ->whereIn('subject_code', $subjects->pluck('subject_code')->toArray())
                    ->get();
                $temp = $mon_hoc_trong_khung;
                $total_credit = 0;
                $total_point = 0;
                foreach ($bang_diem->details as $mon) {
                    $subject_code = $mon->subject_code_pass ?? $mon->subject_code;
                    $temp[$subject_code]['type'] = $mon->type;
                    $temp[$subject_code]['point'] = $mon->point;
                    $item->diem_mon = $temp;
                    if ($mon->type == 2) {
                        // Loại bỏ môn miễn giảm
                        continue;
                    }
                    if ($mon->luot_hoc > 0 || $mon->status == 1) {
                        $total_credit += $mon->num_of_credit;
                        $total_point += $mon->point * $mon->num_of_credit;
                    }
                }
                $item->diem_trung_binh = $total_credit > 0 ? $total_point / $total_credit : 0;
                $item->xep_loai_hoc_tap = $this->getRank($item->diem_trung_binh);
                $item->xep_loai_ren_luyen = "";
                $item->comment = "";
            }
            $view_name = 'excel.gradebook.administrative_class.gradebook_by_period';
            return Excel::download(new GradeBookAdministrativeClass($students, $mon_hoc_trong_khung, $class, $view_name, null, $period), "bang_diem_ky_thu_lop_" . $class->code . "_" . time() . ".xlsx");
        } catch (\Throwable $th) {
            Log::error($th);
            return $this->redirectWithStatus('danger', 'Lỗi khi xuất file.', route('admin.administrative_class.index'));
        }
    }

    public function exportFinalGrade($class, $students, $mon_hoc_trong_khung)
    {
        try {
            $curriculum = $class->curriculum_id;
            $subjects = PeriodSubject::select([
                'period_subject.*', 
                'subject.num_of_theory', 
                'subject.num_of_practice',
            ])
            ->leftJoin('period', 'period_subject.period_id', '=', 'period.id')
            ->leftJoin('subject', 'period_subject.subject_id', '=', 'subject.id')
            ->where('period_subject.curriculum_id', $curriculum)
            ->orderBy('period.ordering', 'asc')
            ->orderBy('period_subject.subject_code', 'asc')
            ->get();
            foreach ($subjects as $item) {
                $mon_hoc_trong_khung[$item->subject_code] = [
                    'point' => null,
                    'type' => null,
                    'status' => 0,
                    'num_of_theory' => $item->num_of_theory,
                    'num_of_practice' => $item->num_of_practice,
                    'num_of_credit' => $item->number_of_credit,
                    'subject_name' => $item->subject_name,
                    'subject_code' => $item->subject_code,
                    'skill_code' => $item->skill_code,
                ];
            }

            foreach ($students as $key => $item) {
                $item->dob_text = Carbon::createFromDate($item->user_DOB)->format('d/m/Y');
                $bang_diem = Transcript::where('user_login', $item->user_login)->first();
                if (!$bang_diem) {
                    continue;
                }
                $bang_diem->details = TranscriptDetail::where('transcript_id', $bang_diem->id)->get();
                $temp = $mon_hoc_trong_khung;
                $total_credit = 0;
                $learned_credit = 0;
                $total_point = 0;
                $pass_credit = 0;
                foreach ($bang_diem->details as $mon) {
                    $subject_code = $mon->subject_code_pass ?? $mon->subject_code;
                    $temp[$subject_code]['type'] = $mon->type;
                    $temp[$subject_code]['point'] = $mon->point;
                    $temp[$subject_code]['status'] = $mon->status;
                    $item->diem_mon = $temp;
                    $total_credit += $mon->num_of_credit;
                    if($mon->status == 1) {
                        $pass_credit += $mon->num_of_credit;
                    }
                    if ($mon->type == 2) {
                        // Loại bỏ môn miễn giảm
                        continue;
                    }
                    if ($mon->luot_hoc > 0 || $mon->status == 1) {
                        $learned_credit += $mon->num_of_credit;
                        $total_point += $mon->point * $mon->num_of_credit;
                    }
                }
                $item->diem_trung_binh = $learned_credit > 0 ? $total_point / $learned_credit : 0;
                $item->xep_loai = $this->getRank($item->diem_trung_binh);
                $item->comment = '';
                if ($pass_credit == $total_credit) {
                    $item->co_the_tot_nghiep = 1;
                } else {
                    $item->co_the_tot_nghiep = 0;
                    $item->comment = 'x';
                }

            }
            $view_name = 'excel.gradebook.administrative_class.gradebook_final';
            return Excel::download(new GradeBookAdministrativeClass($students, $mon_hoc_trong_khung, $class, $view_name), "bang_diem_doi_soat_lop_" . $class->code . "_" . time() . ".xlsx");
        } catch (\Exception $e) {
            Log::error($e);
            return $this->redirectWithStatus('danger', 'Lỗi khi xuất file.', route('admin.administrative_class.index'));
        }
    }

    public function exportGradeBySubject($class_id, $subjectCode)
    {
        try {
            $class = AdministrativeClass::select([
                'administrative_class.*',
                'curriculum.nganh as khoa',
                'curriculum.chuyen_nganh as nganh',
                'brand.education_system',
                'khoa_nhap_hoc.khoa as grade_created_name',
            ])
                ->leftJoin('curriculum', 'administrative_class.curriculum_id', '=', 'curriculum.id')
                ->leftJoin('brand', 'administrative_class.brand_code', '=', 'brand.code')
                ->leftJoin('khoa_nhap_hoc', 'administrative_class.grade_created', '=', 'khoa_nhap_hoc.id')
                ->where('administrative_class.id', $class_id)
                ->first();
            if (!$class) {
                return ResponseBuilder::Fail('Không tìm thấy lớp.');
            }
            $classMembers = AdministrativeClassStudent::where('class_id', $class_id)->get();
            if (!$classMembers) {
                return ResponseBuilder::Fail('Không tìm thấy thành viên trong lớp.');
            }
            $education_systems = config('education_system')->education_systems;
            $class->education_system_name = "";
            foreach ($education_systems as $education_system) {
                if ($education_system['code'] == $class->education_system) {
                    $class->education_system_name = $education_system['name'];
                    break;
                }
            }
            $groupIds = $this->getGroupByAdministrativeClass($class_id, $subjectCode);
            $groups = Group::with('groupMembers')->whereIn('list_group.id', $groupIds)->orderBy('list_group.id', 'desc')->get();
            if (count($groups) == 0) {
                return $this->redirectWithStatus('danger', 'Không tìm thấy lớp môn ' . $subjectCode . ' của lớp ' . $class->code . '.', route('admin.administrative_class.index'));
            }
            
            $history_status = config('status')->history_status;
            foreach ($groups as $group) {
                $activities = $group->activities;
                $group->num_of_lesson = $activities->count();
                $attendanceTeacher = $activities->pluck('leader_login')->toArray();
                $group->teachers = User::whereIn('user_login', $attendanceTeacher)->get();
                $grade_temp = [];
                $grade_filter = [];
                $group_grade_id = [];
                $course_id = $group->body_id;
                $grade_lock_list = $group->grade_lock_list;
                $history_status = config('status')->history_status;
                if ($grade_lock_list != '') {
                    $grade_lock_list = explode(',', $grade_lock_list);
                } else {
                    $grade_lock_list = [];
                }
    
                $students = GroupMember::where('groupid', $group->id)->orderBy('member_login')->get();
                $students = $students->whereIn('member_login', $classMembers->pluck('student_code')->toArray());
    
                $group_grades = GradeGroup::query()
                    ->where('syllabus_id', $group->syllabus_id)
                    ->where('subject_id', $group->psubject_id)
                    ->orderBy('id')
                    ->get();
                $group_grade_ids = $group_grades->pluck('id')->toArray();
                
                $grades = Grade::select([
                        'id', 
                        'grade_name', 
                        'grade_group_id', 
                        'weight', 
                        'minimum_required', 
                        'is_final_exam', 
                        'bonus_type', 
                        'max_point', 
                        'num_of_child_score',
                    ])
                    ->whereIn('grade_group_id', $group_grade_ids)
                    ->orderBy('grade_group_id')
                    ->orderBy('weight')
                    ->get();
    
    
                $syllabus = GradeSyllabus::find($group->syllabus_id);
                $tb_temp_grade = [];
                foreach ($group_grades as $item) {
                    $group_grade_id[] = $item->id;
                    $tb_temp_grade[$item->id]['weight'] = $item->weight;
                    $tb_temp_grade[$item->id]['tb_grade'] = 0;
                    $tb_temp_grade[$item->id]['minimum_required'] = $item->minimum_required ?? 0;
    
                    foreach ($grades as $grade) {
                        if ($item->id == $grade->grade_group_id) {
                            $grade->tutor_required = $item->tutor_required;
                            $grade_filter[] = $grade;
                        }
                    }
                }
                
                foreach ($grade_filter as $item) {
                    $item->locked = in_array($item->id, $grade_lock_list) ? 1 : 0;
                    $grade_temp[$item->id] = [
                        'point' => null,
                        'weight' => $item->weight,
                        'minimum_required' => $item->minimum_required,
                        'is_final_exam' => $item->is_final_exam,
                        'grade_group_id' => $item->grade_group_id,
                        'pass' => false,
                        'bonus_type' => $item->bonus_type,
                        'locked' => 0,
                        'max_point' => $item->max_point,
                        'grade_detail' => [0.0],
                    ];
                    $item['grade_detail'] = [0.0];
                }
                
                foreach ($students as $student) {
                    $student->load('user');
                    if (!isset($student->user->user_code)) {
                        throw new \Exception("User code not found");
                    }
                    $student->user_code = $student->user->user_code;
                    $tong = 0;
                    $grades_temp = CourseGrade::where('login', $student->member_login)
                        ->where('groupid', $student->groupid)
                        ->whereIn('grade_group_id', $group_grade_id)
                        ->get();
                    $lich_su = CourseResult::select('val', 'grade')
                        ->where('student_login', $student->member_login)
                        ->where('groupid', $student->groupid)
                        ->where('course_id', $course_id)
                        ->where('subject_id', $group->psubject_id)
                        ->first();
    
                    if ($lich_su) {
                        $status_subject = $lich_su->val;
                    } else {
                        $status_subject = 0;
                    }
    
                    $temp = $grade_temp;
                    $final_score = 0;
                    $countPointIsNull = count($grades_temp) == count($grade_filter);
                    $danger_point = 0;
                    $idGradeGroup = 0;
                    $tbGrade = 0;
                    foreach ($grades_temp as $item) {
                        if (isset($temp[$item->grade_id])) {
                            $temp[$item->grade_id]['point'] = $item->val;
                            $temp[$item->grade_id]['locked'] = $item->locked;
                            if ($temp[$item->grade_id]['point'] >= $temp[$item->grade_id]['minimum_required']) {
                                $temp[$item->grade_id]['pass'] = true;
                            }
    
                            // check + diem final 1 hay final 2nd vao tong
                            if ($item->is_final === 1) {
                                if ($item->is_resit < 1) {
                                    $final_score = ($temp[$item->grade_id]['point'] * $temp[$item->grade_id]['weight']) / 100;
                                } else {
                                    if ($temp[$item->grade_id]['point'] !== null) {
                                        $tong -= $final_score;
                                    }
                                }
                            }
                            $tong += ($temp[$item->grade_id]['point'] * $temp[$item->grade_id]['weight']) / 100;
                            // Kiểm tra sinh viên có trượt do nhóm điểm thành phần không
                            if ($status_subject == 0) {
                                // loai điểm, nhóm điểm kết thúc môn, điểm bonus
                                // if ($temp[$item->grade_id]['is_final_exam'] == 1) {
                                //     if (isset($temp[$item->grade_id]['grade_group_id'])) {
                                //         unset($temp[$item->grade_id]['grade_group_id']);
                                //     }
                                //     continue;
                                // }
                                if ($temp[$item->grade_id]['bonus_type'] == 1) {
                                    continue;
                                }
                                // kiểm tra có đầu điểm nào trượt trong nhóm không phải nhóm điểm kết thúc môn
                                if (!$temp[$item->grade_id]['pass']) {
                                    $danger_point++;
                                }
    
                                $idGradeGroup = $item['grade_group_id'];
                                if ($tb_temp_grade[$idGradeGroup]['weight'] != 0) {
                                    $tbGrade += floatval($temp[$item->grade_id]['point']) * ($temp[$item->grade_id]['weight'] / $tb_temp_grade[$idGradeGroup]['weight']);
                                }
                                $tb_temp_grade[$item->id]['tb_grade'] = 0;
                            }
                            if ($item['grade_detail']) {
                                $temp[$item->grade_id]['grade_detail'] = json_decode($item['grade_detail'], true);
                            }
                        }
                    }
                    $group_grade_point = [];
                    foreach ($group_grades as $gGroup) {
                        $tongGroupGrade = 0;
                        foreach ($temp as $item) {
                            if ($item['grade_group_id'] == $gGroup->id) {
                                $tongGroupGrade += $item['point'] * $item['weight'];
                            }
                        }
                        $group_grade_point[$gGroup->id] = round($tongGroupGrade / $gGroup->weight, 1);
                    }
                    if ($idGradeGroup != 0) {
                        if ($tbGrade < $tb_temp_grade[$idGradeGroup]['minimum_required']) {
                            $danger_point++;
                        }
                        if ($danger_point > 0) {
                            $status_subject = -2;
                        }
                    }
                    $student->group_grade_point = $group_grade_point;
                    $student->grade_point = $temp;
                    $student->tong = round($lich_su->grade ?? 0, 1);
                    $student->grade_letter = self::convertNumToTextGPAPoint($student->tong);
                    $student->status_subject = $history_status[$status_subject];
                    $student->xep_loai_hoc_tap = self::getRank($student->tong);
                    $student->enough_point = $countPointIsNull;
                }
                $group_grade_id_text = implode(',', GradeGroup::query()
                    ->where('syllabus_id', $group->syllabus_id)
                    ->where('subject_id', $group->psubject_id)
                    ->where('tutor_required', 1)
                    ->orderBy('id')
                    ->pluck('id')
                    ->toArray()
                );
                $group->grades = $grades ?? [];
                $group->syllabus = $syllabus ?? [];
                $group->students = $students ?? [];
                $group->group_grades = $group_grades ?? [];
                $group->grade_filter = $grade_filter ?? [];
                $group->group_grade_id_text = $group_grade_id_text;
            }   
            
            $export = new GradeBookExport($groups, $class);
            return Excel::download($export, 'bang_diem_theo_mon_lop_' . $class->code . '_' . time() . '.xlsx');
        }
        catch (\Exception $e) {
            Log::error($e);
            return $this->redirectWithStatus('danger', 'Lỗi khi xuất file.', route('admin.administrative_class.index'));
        }
    }

    private function getRank($point_avg)
    {
        if ($point_avg >= 9.2) {
            return 'Xuất sắc';
        } elseif ($point_avg >= 8.5 && $point_avg < 9.2) {
            return 'Giỏi';
        } elseif ($point_avg >= 7 && $point_avg < 8.5) {
            return 'Khá';
        } elseif ($point_avg >= 5.5 && $point_avg < 7) {
            return 'Trung bình khá';
        } elseif ($point_avg >= 4 && $point_avg < 5.5) {
            return 'Trung bình';
        } elseif ($point_avg < 4 && $point_avg > 0) {
            return 'Yếu';
        } else {
            return 'Yếu';
        }
    }

    public function getClassPeriods($request)
    {
        $class = AdministrativeClass::find($request->class_id);
        if (!$class) {
            return ResponseBuilder::Fail('Không tìm thấy lớp.');
        }
        $periods = Period::where('curriculum_id', $class->curriculum_id)->get();
        return ResponseBuilder::Success($periods);
    }

    public function getGroupByAdministrativeClass($class_id, $subject_code)
    {
        try {
            $class = AdministrativeClass::find($class_id);
            if (!$class) {
                return ResponseBuilder::Fail('Không tìm thấy lớp.');
            }
    
            $user = User::where('administrative_class', $class->code)->get();
    
            $userCodes = $user->pluck('user_code')->toArray();
    
            $groups = Group::select('list_group.id')
                ->join('group_member', 'list_group.id', '=', 'group_member.groupid')
                ->where('list_group.psubject_code', $subject_code)
                ->whereIn('group_member.user_code', $userCodes)
                ->groupBy('list_group.id')
                ->get()->pluck('id')->toArray();
    
            return $groups;
        } catch (\Exception $ex) {
            Log::error($ex);
            return [];
        }

    }
}
