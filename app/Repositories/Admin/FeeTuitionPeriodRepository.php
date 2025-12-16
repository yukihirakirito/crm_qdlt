<?php


namespace App\Repositories\Admin;

use App\Models\Fee\TuitionPeriod;
use App\Models\Brand;
use App\Models\Dra\Period;
use App\Models\Dra\PeriodSubject;
use App\Models\Fee\FeeSubject;
use App\Models\Fee\StudentDebt;
use App\Models\Fee\TuitionPeriodStudent;
use App\Models\Fee\TuitionPeriodSubject;
use App\Models\Fu\ActionLog;
use App\Models\Fu\User;
use App\Models\KhoaNhapHoc;
use App\Repositories\BaseRepository;
use App\Utils\ResponseBuilder;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class FeeTuitionPeriodRepository extends BaseRepository
{
    public function getModel()
    {
        return TuitionPeriod::class;
    }

    public function getListFeeTuitionPeriod(Request $request)
    {
        try {
            $search = $request->search ?? null;
            $perPage = $request->per_page;
            $tuitionPeriod = TuitionPeriod::select([
                'fee_tuition_period.*',
                'term.term_name',
                'khoa_nhap_hoc.khoa as admission_course_name'
            ]);
            $tuitionPeriod->with(['paidStudents', 'pendingStudents']);
            $tuitionPeriod->leftJoin('term', 'fee_tuition_period.term_id', '=', 'term.id');
            $tuitionPeriod->leftJoin('khoa_nhap_hoc', 'fee_tuition_period.khoa_nhap_hoc', '=', 'khoa_nhap_hoc.id');
            if ($search && $search != '') {
                $tuitionPeriod->where('fee_tuition_period.name', 'like', "%{$search}%");
            }
            $tuitionPeriod->orderBy('fee_tuition_period.id', 'desc');
            $tuitionPeriod = $tuitionPeriod->paginate($perPage);

            return ResponseBuilder::Success($tuitionPeriod, "Lấy danh sách đợt thu học phí thành công!");
        } catch (\Throwable $th) {
            Log::error($th);
            return ResponseBuilder::Fail("Có lỗi xảy ra!");
        }
    }

    public function createFeeTuitionPeriod(Request $request)
    {
        try {
            $validate = Validator::make($request->all(), [
                'name' => 'required',
                'fee_type' => 'required',
                'term_id' => 'required|exists:term,id',
                'admission_course_id' => 'required|exists:khoa_nhap_hoc,id',
                'start_date' => 'required',
                'end_date' => 'required',
                'brand_code' => 'nullable',
                'description' => 'required',
            ], [
                'name.required' => 'Vui lòng nhập tên',
                'fee_type.required' => 'Vui lòng chọn loại phí',
                'term_id.required' => 'Vui lòng chọn kỳ',
                'admission_course_id.required' => 'Vui lòng chọn khóa',
                'start_date.required' => 'Vui lòng nhập ngày bắt đầu',
                'end_date.required' => 'Vui lòng nhập ngày kết thúc',
                'brand_code.required' => 'Vui lòng chọn thương hiệu',
                'description.required' => 'Vui lòng nhập mô tả',
            ]);
    
            if ($validate->fails()) {
                return ResponseBuilder::Fail($validate->errors()->first());
            }
            if ($request->brand_code) {
                $brand = Brand::where('code', $request->brand_code)->first();
                if (!$brand) {
                    return ResponseBuilder::Fail('Ngành học không tồn tại!');
                }
            }

            $check = TuitionPeriod::where('term_id', $request->term_id)
                ->where('khoa_nhap_hoc', $request->admission_course_id)
                ->where('brand_code', $request->brand_code)
                ->where('fee_type', $request->fee_type)
                ->first();

            if ($check) {
                return ResponseBuilder::Fail('Ngành thuộc khoá nhập học đã được tạo đợt thu học phí cho kỳ học này!');
            }

            $staff_login = Auth::user()->user_login;
            $tuitionPeriod = TuitionPeriod::create([
                'name' => $request->name,
                'description' => $request->description,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'brand_code' => $request->brand_code,
                'fee_type' => $request->fee_type,
                'term_id' => $request->term_id,
                'khoa_nhap_hoc' => $request->admission_course_id,
                'created_by' => $staff_login,
                'status' => TuitionPeriod::PERIOD_STATUS_PENDING, // Nháp
            ]);
    
            return ResponseBuilder::Success($tuitionPeriod, "Tạo đợt thu học phí thành công!");
        } catch (\Throwable $th) {
            Log::error($th);
            return ResponseBuilder::Fail("Có lỗi xảy ra!");
        }
    }

    public function deleteFeeTuitionPeriod(Request $request) {
        try {
            $periodId = $request->id;
            $tuitionPeriod = TuitionPeriod::where('id', $periodId)->first();
            if (!$tuitionPeriod) {
                return ResponseBuilder::Fail('Đợt thu học phí không tồn tại!');
            }
            if ($tuitionPeriod->status !== TuitionPeriod::PERIOD_STATUS_PENDING) {
                return ResponseBuilder::Fail('Đợt thu học phí không thể xóa!');
            }
            if ($tuitionPeriod->created_by != Auth::user()->user_login) {
                return ResponseBuilder::Fail('Bạn không có quyền xóa đợt thu học phí này!');
            }
            if ($tuitionPeriod->delete()) {
                TuitionPeriodStudent::where('tuition_period_id', $periodId)->delete();
                TuitionPeriodSubject::where('tuition_period_id', $periodId)->delete();
                ActionLog::create([
                    'object'        => 'tuition_period',
                    'auth'          => auth()->user()->user_login,
                    'action'        => 'delete',
                    'description'   => "Xóa đợt thu học phí $periodId bởi " . auth()->user()->user_login ,
                    'object_id'     => "",
                    'data_changed'  => "",
                    'ip'            => $request->getClientIp(),
                ]);
            }

            return ResponseBuilder::Success([], "Xóa thành công!");
        } catch (\Throwable $th) {
            Log::error($th);
            return ResponseBuilder::Fail("Có lỗi xảy ra!");
        }
    }

    public function getDetailFeeTuitionPeriod(Request $request)
    {
        try {
            $periodId = $request->id;
            $search = $request->search;
            $perPage = $request->per_page;
            $periodStudents = TuitionPeriodStudent::select([
                'fee_tuition_period_student.*',
                'fee_tuition_period.status as deployment',
                DB::Raw("concat(trim( user_surname ), ' ', trim( user_middlename ), ' ', trim( user_givenname )) as student_name"),
                'user.kithu',
                'user.study_status_code',
                'user.brand_name',
            ])
            ->with(['subjects' => function ($query) use ($periodId) {
                $query->select([
                    'id',
                    'tuition_period_id',
                    'student_code',
                    'subject_code',
                    'amount',
                    'curriculum_id',
                    'subject_name',
                    'status',
                    'created_at'
                ]);
                $query->where('tuition_period_id', $periodId);
            }])
            ->leftJoin('fee_tuition_period', 'fee_tuition_period_student.tuition_period_id', '=', 'fee_tuition_period.id')
            ->leftJoin('user', 'fee_tuition_period_student.student_code', '=', 'user.user_code')
            ->where('tuition_period_id', $periodId)

            ->when($search && $search != '', function ($query) use ($search) {
                return $query->where('user.user_code', 'like', "%{$search}%");
            })
            ->paginate($perPage);
            if (!$periodStudents) {
                return ResponseBuilder::Fail('Đợt thu học phí không tồn tại!');
            }
            return ResponseBuilder::Success($periodStudents, "Lấy thông tin đợt thu học phí thành công!");
        } catch (\Throwable $th) {
            Log::error($th);
            return ResponseBuilder::Fail("Có lỗi xảy ra!");
        }
    }

    public function scanAllStudents(Request $request)
    {
        try {
            $periodId = $request->id;
            $tuitionPeriod = TuitionPeriod::where('id', $periodId)->first();
            if (!$tuitionPeriod) {
                return ResponseBuilder::Fail('Đợt thu học phí không tồn tại!');
            }

            $khoanhaphoc = KhoaNhapHoc::find($tuitionPeriod->khoa_nhap_hoc);
            $gradeCreate = $khoanhaphoc->khoa;
            $brandCode = $tuitionPeriod->brand_code;
            $query = User::where('user.user_level', 3)
                ->whereNotNull('user.curriculum_id')
                ->when($brandCode, function ($query) use ($brandCode) {
                    $query->leftJoin('curriculum', 'user.curriculum_id', '=', 'curriculum.id');
                    $query->where('curriculum.brand_code', $brandCode);
                    return $query;
                })
                ->where('user.grade_create', $gradeCreate)
                ->whereIn('user.study_status_code', ['DH', 'HL']);
            
            $studentCodes = $query->pluck('user.user_code')->toArray();

            $curriculumIds = $query->pluck('user.curriculum_id')->toArray();
            foreach ($curriculumIds as $curriculumId) {
                $periodIds = Period::where('curriculum_id', $curriculumId)->pluck('id');

                $periodSubjects = PeriodSubject::leftJoin('fee_subject', function ($join) {
                        $join->on('period_subject.subject_code', '=', 'fee_subject.subject_code')
                             ->on('period_subject.curriculum_id', '=', 'fee_subject.curriculum_id');
                    })
                    ->whereIn('period_subject.period_id', $periodIds)
                    ->whereNull('fee_subject.id') // chỉ lấy những cái chưa có trong fee_subject
                    ->get();

                if (count($periodSubjects) > 0) {
                    $subjectCodes = $periodSubjects->pluck('subject_code')->toArray();
                    $subectCodes = implode(',', $subjectCodes);
                    return ResponseBuilder::Fail("Vui lòng bổ sung biểu phí môn học $subectCodes cho khung #$curriculumId.");
                }

            }

            $students = [];
            foreach (array_chunk($studentCodes, 500) as $array) {
                $periodSubjects = User::select([
                    'user.user_code',
                    'user.kithu',
                    'user.curriculum_id',
                    'period_subject.subject_id',
                    'period_subject.subject_code',
                    'period_subject.subject_name',
                    'period.ordering',
                    'period.curriculum_id',
                    'fee_subject.tuition_fee'
                ])
                ->leftJoin('period', function ($join) {
                    $join->on('period.curriculum_id', '=', 'user.curriculum_id')
                        ->on('period.ordering', '=', 'user.kithu');
                })
                ->leftJoin('period_subject', 'period_subject.period_id', '=', 'period.id')
                ->leftJoin('fee_subject', function ($join) {
                    $join->on('period_subject.subject_code', '=', 'fee_subject.subject_code')
                        ->on('period.curriculum_id', '=', 'fee_subject.curriculum_id');
                })
                ->whereIn('user.user_code', $array)
                ->get();
                $students = array_merge($students, $periodSubjects->toArray());
            }
            
            $now = Carbon::now();
            $studentTuition = [];
            foreach ($students as $student) {
                if (!$student['tuition_fee']) {
                    continue;
                }
                $studentTuition[$student['user_code'] . '-' . $student['ordering']][] = [
                    'tuition_period_id' => $periodId,
                    'student_code' => $student['user_code'],
                    'subject_id' => $student['subject_id'],
                    'subject_code' => $student['subject_code'],
                    'subject_name' => $student['subject_name'],
                    'amount' => $student['tuition_fee'],
                    'curriculum_id' => $student['curriculum_id'],
                    'created_at' => $now,
                ];
            }
            $affected = 0;
            try {
                DB::beginTransaction();
                foreach ($studentTuition as $index => $tuition) {
                    $array = explode('-', $index);
                    $studentCode = $array[0];
                    $kithu = $array[1];
                    $studentData = [
                        'tuition_period_id' => $periodId,
                        'student_code' => $studentCode,
                        'kithu' => $kithu,
                        'status' => TuitionPeriodStudent::STUDENT_DEBT_STATUS_PENDING, // Chưa thanh toán
                        'created_at' => $now,
                        'fee_type' => "HP",
                    ];

                    TuitionPeriodStudent::upsert(
                        [$studentData],
                        ['tuition_period_id','student_code'],
                        ['kithu','status','created_at','fee_type']
                    );
                    TuitionPeriodSubject::upsert(
                        $tuition,
                        ['tuition_period_id', 'student_code', 'subject_code'],
                        ['subject_id', 'subject_name','amount', 'curriculum_id', 'created_at']
                    );
                    $affected += count($tuition);
                }
                DB::commit();
            } catch (\Throwable $th) {
                DB::rollBack();
                Log::error($th);
                return ResponseBuilder::Fail("Có lỗi xảy ra khi tải học phí sinh viên!");
            }
            return ResponseBuilder::Success([], "Thành công! Có $affected bản ghi được cập nhật!");
        } catch (\Throwable $th) {
            Log::error($th);
            return ResponseBuilder::Fail("Có lỗi xảy ra!");
        }
    }

    public function deleteStudentTuitionPeriod(Request $request)
    {
        try {
            $studentPeriodId = $request->id ?? null;
            $tuitionPeriodId = $request->tuition_period_id ?? null;
            $studentCode = $request->student_code ?? null;
            $tuitionPeriodStudent = TuitionPeriodStudent::where('id', $studentPeriodId)
                ->where('tuition_period_id', $tuitionPeriodId)
                ->where('student_code', $studentCode)
                ->first();
            
            if (!$tuitionPeriodStudent) {
                return ResponseBuilder::Fail('Không tìm thấy thông tin sinh viên!');
            }
            $tuitionPeriodId = $tuitionPeriodStudent->tuition_period_id;
            $studentCode = $tuitionPeriodStudent->student_code;

            $subjectDeleted = TuitionPeriodSubject::where('tuition_period_id', $tuitionPeriodId)->where('student_code', $studentCode)->delete();
            if (!$subjectDeleted) {
                return ResponseBuilder::Fail('Lỗi khi xoá học phí của sinh viên!');
            }
            if ($tuitionPeriodStudent->delete()) {
                ActionLog::create([
                    'object'        => 'tuition_period',
                    'auth'          => auth()->user()->user_login,
                    'action'        => 'delete_student',
                    'description'   => "Xóa sinh viên $studentCode khỏi đợt thu học phí $tuitionPeriodId" ,
                    'object_id'     => "",
                    'data_changed'  => "",
                    'ip'            => $request->getClientIp(),
                ]);
                return ResponseBuilder::Success([], "Xóa thành công!");
            }
            return ResponseBuilder::Fail("Có lỗi xảy ra!");
        } catch (\Throwable $th) {
            Log::error($th);
            return ResponseBuilder::Fail("Có lỗi xảy ra!");
        }
    }

    public function deleteStudentSubjectTuitionPeriod(Request $request)
    {
        try {
            $subjectPeriodId = $request->id ?? null;
            $tuitionPeriodId = $request->tuition_period_id ?? null;
            $studentCode = $request->student_code ?? null;
            $subjectCode = $request->subject_code ?? null;

            $tuitionPeriodSubject = TuitionPeriodSubject::where('id', $subjectPeriodId)
                ->where('tuition_period_id', $tuitionPeriodId)
                ->where('student_code', $studentCode)
                ->where('subject_code', $subjectCode)
                ->first();
            if (!$tuitionPeriodSubject) {
                return ResponseBuilder::Fail('Không tìm thấy thông tin học phí của sinh viên!');
            }
            if ($tuitionPeriodSubject->delete()) {
                ActionLog::create([
                    'object'        => 'tuition_period',
                    'auth'          => auth()->user()->user_login,
                    'action'        => 'delete',
                    'description'   => "Xóa môn $subjectCode của sinh viên $studentCode khỏi đợt thu học phí $tuitionPeriodId" ,
                    'object_id'     => "",
                    'data_changed'  => "",
                    'ip'            => $request->getClientIp(),
                ]);
                return ResponseBuilder::Success([], "Xóa thành công!");
            }
            return ResponseBuilder::Fail("Có lỗi xảy ra!");
        } catch (\Throwable $th) {
            Log::error($th);
            return ResponseBuilder::Fail("Có lỗi xảy ra!");
        }
    }

    public function approveFeeTuitionPeriod(Request $request)
    {
        try {
            DB::beginTransaction();
            $tuitionPeriodId = $request->id ?? null;
            $tuitionPeriod = TuitionPeriod::where('id', $tuitionPeriodId)->first();
            if (!$tuitionPeriod) {
                return ResponseBuilder::Fail('Đợt thu học phí không tồn tại!');
            }
            $tuitionPeriodSubject = $this->prepareDataForDebt($tuitionPeriodId);
            if (count($tuitionPeriodSubject) == 0) {
                return ResponseBuilder::Fail('Lỗi khi duyệt dữ liệu đợt thu học phí!');
            }
            $staff_login = Auth::user()->user_login;
            foreach ($tuitionPeriodSubject as $key => $debt) {
                StudentDebt::create([
                    'user_code' => $debt['user_code'],
                    'user_login' => $debt['user_login'],
                    'term_id' => $debt['term_id'],
                    'term_name' => $debt['term_name'],
                    'fee_type_id' => $debt['fee_type_id'],
                    'fee_type_code' => $debt['fee_type_code'],
                    'original_amount' => $debt['original_amount'],
                    'amount' => $debt['amount'],
                    'paid_amount' => 0,
                    'status' => StudentDebt::STATUS_PENDING, // Chờ thanh toán
                    'description' => $debt['note'],
                    'created_by' => $staff_login,
                    'tuition_period_subject_id' => $debt['tuition_period_subject_id'],
                    'subject_id' => $debt['subject_id'],
                    'subject_code' => $debt['subject_code'],
                    'subject_name' => $debt['subject_name'],
                ]);
            }

            $now = Carbon::now();
            $tuitionPeriod->status = TuitionPeriod::PERIOD_STATUS_IN_PROGRESS; // Đã duyệt
            $tuitionPeriod->approved_by = auth()->user()->user_login;
            $tuitionPeriod->updated_at = $now;
            if ($tuitionPeriod->save()) {
                ActionLog::create([
                    'object'        => 'tuition_period',
                    'auth'          => auth()->user()->user_login,
                    'action'        => 'approve',
                    'description'   => "Duyệt đợt thu học phí $tuitionPeriodId" ,
                    'object_id'     => "",
                    'data_changed'  => "",
                    'ip'            => $request->getClientIp(),
                ]);
                DB::commit();
                return ResponseBuilder::Success([], "Duyệt thành công!");
            }
            DB::rollBack();
            return ResponseBuilder::Fail("Có lỗi xảy ra!");
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error($th);
            return ResponseBuilder::Fail("Có lỗi xảy ra!");
        }
    }

    public function prepareDataForDebt($tuitionPeriodId) {
        try {
            $tuitionPeriodSubject = TuitionPeriodStudent::select([
                    'fee_tuition_period_subject.student_code as user_code',
                    'fee_tuition_period_subject.student_code as user_login',
                    DB::raw('CONCAT(user.user_surname, " ", user.user_middlename, " ", user.user_givenname) as user_name'),
                    'term.id as term_id',
                    'term.term_name as term_name',
                    'fee_types.id as fee_type_id',
                    'fee_types.code as fee_type_code',
                    'fee_tuition_period_subject.amount as original_amount',
                    'fee_tuition_period_subject.amount',
                    'fee_tuition_period.name as note',
                    'fee_tuition_period_subject.id as tuition_period_subject_id',
                    'fee_tuition_period_subject.subject_id',
                    'fee_tuition_period_subject.subject_code',
                    'fee_tuition_period_subject.subject_name',
                ])
                ->leftJoin('user', 'fee_tuition_period_student.student_code', '=', 'user.user_code')
                ->leftJoin('fee_tuition_period', 'fee_tuition_period_student.tuition_period_id', '=', 'fee_tuition_period.id')
                ->leftJoin('fee_tuition_period_subject', 'fee_tuition_period_subject.student_code', '=', 'fee_tuition_period_student.student_code')
                ->leftJoin('term', 'fee_tuition_period.term_id', '=', 'term.id')
                ->leftJoin('fee_types', 'fee_tuition_period_student.fee_type', '=', 'fee_types.code')
                ->where('fee_tuition_period_subject.tuition_period_id', $tuitionPeriodId)
                ->get()->toArray();
            return $tuitionPeriodSubject;
        } catch (\Throwable $th) {
            Log::error($th);
            return [];
        }
    }

    public function cancelFeeTuitionPeriod(Request $request) {
        try {
            $id = $request->id ?? null;
            $tuitionPeriod = TuitionPeriod::where('id', $id)->first();
            if (!$tuitionPeriod) {
                return ResponseBuilder::Fail('Đợt thu học phí không tồn tại!');
            }
            $now = Carbon::now();
            DB::beginTransaction();
            $tuitionPeriod->status = TuitionPeriod::PERIOD_STATUS_CANCEL; // Đã huỷ
            $tuitionPeriod->updated_at = $now;

            $tuitionPeriodStudent = TuitionPeriodStudent::where('tuition_period_id', $id)
                ->update([
                    'status' => TuitionPeriodStudent::STUDENT_DEBT_STATUS_CANCEL,
                ]);
            if (!$tuitionPeriodStudent) {
                DB::rollBack();
                return ResponseBuilder::Fail('Lỗi khi huỷ đợt thu học phí của sinh viên!');
            }

            $tuitionPeriodSubject = TuitionPeriodSubject::where('tuition_period_id', $id)
                ->update([
                    'status' => TuitionPeriodSubject::SUBJECT_DEBT_STATUS_CANCEL,
                ]);

            if (!$tuitionPeriodSubject) {
                DB::rollBack();
                return ResponseBuilder::Fail('Lỗi khi huỷ phí môn học của sinh viên!');
            }
            if ($tuitionPeriod->save()) {
                ActionLog::create([
                    'object'        => 'tuition_period',
                    'auth'          => auth()->user()->user_login,
                    'action'        => 'cancel',
                    'description'   => "Huỷ đợt thu học phí $id" ,
                    'object_id'     => "",
                    'data_changed'  => "",
                    'ip'            => $request->getClientIp(),
                ]);
                DB::commit();    
                return ResponseBuilder::Success([], "Đợt thu học phí đã được hủy!");
            }
            return ResponseBuilder::Fail("Có lỗi xảy ra!");
        } catch (\Throwable $th) {
            Log::error($th);
            return ResponseBuilder::Fail("Có lỗi xảy ra!");
        }
    }

    public function exportFeeTuitionPeriod(Request $request) {
        try {
            $search = $request->search ?? null;
            $tuitionPeriod = TuitionPeriod::select([
                'fee_tuition_period.*',
                'term.term_name',
                'khoa_nhap_hoc.khoa as admission_course_name',
                'brand.major as brand_name',
                DB::raw("CASE 
                    WHEN fee_tuition_period.status = 1 THEN 'Đang triển khai'
                    WHEN fee_tuition_period.status = 2 THEN 'Đã kết thúc' 
                    WHEN fee_tuition_period.status = 0 THEN 'Chờ duyệt' 
                    WHEN fee_tuition_period.status = -1 THEN 'Đã huỷ' 
                    ELSE 'Không xác định' 
                END as status_name"),
            ]);
            $tuitionPeriod->with(['paidStudents', 'pendingStudents']);
            $tuitionPeriod->leftJoin('term', 'fee_tuition_period.term_id', '=', 'term.id');
            $tuitionPeriod->leftJoin('khoa_nhap_hoc', 'fee_tuition_period.khoa_nhap_hoc', '=', 'khoa_nhap_hoc.id');
            $tuitionPeriod->leftJoin('brand', 'fee_tuition_period.brand_code', '=', 'brand.code');
            if ($search && $search != '') {
                $tuitionPeriod->where('fee_tuition_period.name', 'like', "%{$search}%");
            }
            $tuitionPeriod->orderBy('fee_tuition_period.id', 'desc');
            $tuitionPeriod = $tuitionPeriod->get(); 
            
            $file_name = 'danh-sach-dot-thu-hoc-phi.csv';
            $filePath = storage_path('app/' . $file_name);
    
            // Ghi dữ liệu vào file CSV
            $csvFile = fopen($filePath, 'w');
    
            // Thêm BOM UTF-8 để tránh lỗi font khi mở bằng Excel
            fprintf($csvFile, chr(0xEF) . chr(0xBB) . chr(0xBF));
            $header = [
                'STT',
                'Tên đợt thu',
                'Học kỳ',
                'Khoá nhập học',
                'Mã ngành',
                'Tên ngành',
                'Ngày bắt đầu',
                'Ngày kết thúc',
                'Trạng thái',
                'Số sinh viên đã hoàn thành',
                'Số sinh viên chưa hoàn thành',
                'Người duyệt',
                'Thời gian tạo',
                'Thời gian cập nhật',
                'Mô tả'
            ];
            
            fputcsv($csvFile, $header);
            foreach ($tuitionPeriod as $key => $line) {
                fputcsv($csvFile, [
                    $key + 1,
                    $line->name,
                    $line->term_name,
                    $line->admission_course_name,
                    $line->brand_code,
                    $line->brand_name,
                    $line->start_date,
                    $line->end_date,
                    $line->status_name,
                    $line->paidStudents->count(),
                    $line->pendingStudents->count(),
                    $line->approved_by, 
                    $line->created_at,
                    $line->updated_at,
                    $line->description,
                ]);
            }
            fclose($csvFile);
    
            return response()->download($filePath)->deleteFileAfterSend(true);
        } catch (\Throwable $th) {
            Log::error($th);
            return ResponseBuilder::Fail("Có lỗi xảy ra!");
        }
    }

    public function exportFeeTuitionPeriodSubject(Request $request) {
        try {
            $tuitionPeriodId = $request->tuition_period_id;
            $tuitionPeriodSubject = TuitionPeriodStudent::select([
                'fee_tuition_period_subject.id',
                'fee_tuition_period_subject.student_code',
                'fee_tuition_period_subject.subject_code',
                'fee_tuition_period_subject.subject_name',
                'fee_tuition_period_subject.amount',
                'fee_tuition_period_subject.status',
                'fee_tuition_period_student.kithu',
                'fee_tuition_period_student.fee_type',
                'fee_tuition_period_student.created_at',
                'fee_tuition_period.name as tuition_period_name',
                'fee_tuition_period.start_date as tuition_period_start_date',
                'fee_tuition_period.end_date as tuition_period_end_date',
                'fee_tuition_period.approved_by',
                'brand.code as brand_code',
                'brand.name as brand_name',
                'term.term_name as term_name',
                DB::raw("CASE 
                    WHEN fee_tuition_period_subject.status = 1 THEN 'Đã thanh toán'
                    WHEN fee_tuition_period_subject.status = 0 THEN 'Chưa thanh toán' 
                    WHEN fee_tuition_period_subject.status = -1 THEN 'Đã huỷ' 
                    ELSE 'Không xác định' 
                END as status_name"),
                DB::raw('CONCAT(user.user_surname, " ", user.user_middlename, " ", user.user_givenname) as student_name')
            ])
            ->leftJoin('user', 'fee_tuition_period_student.student_code', '=', 'user.user_code')
            ->leftJoin('fee_tuition_period', 'fee_tuition_period_student.tuition_period_id', '=', 'fee_tuition_period.id')
            ->leftJoin('fee_tuition_period_subject', 'fee_tuition_period_subject.student_code', '=', 'fee_tuition_period_student.student_code')
            ->leftJoin('brand', 'fee_tuition_period.brand_code', '=', 'brand.code')
            ->leftJoin('term', 'fee_tuition_period.term_id', '=', 'term.id')
            ->where('fee_tuition_period_subject.tuition_period_id', $tuitionPeriodId)->get();
            
            $file_name = 'chi-tiet-dot-thu-hoc-phi.csv';
            $filePath = storage_path('app/' . $file_name);
    
            // Ghi dữ liệu vào file CSV
            $csvFile = fopen($filePath, 'w');
    
            // Thêm BOM UTF-8 để tránh lỗi font khi mở bằng Excel
            fprintf($csvFile, chr(0xEF) . chr(0xBB) . chr(0xBF));
            $header = [
                'STT',
                'Tên đợt thu',
                'Học kỳ',
                'Mã ngành',
                'Tên ngành',
                'Ngày bắt đầu',
                'Ngày kết thúc',
                'Mã sinh viên',
                'Tên sinh viên',
                'Kì thứ',
                'Loại phí',
                'Mã môn',
                'Tên môn',
                'Trạng thái',
                'Người duyệt',
                'Thời gian tạo',
            ];
            
            fputcsv($csvFile, $header);
            foreach ($tuitionPeriodSubject as $key => $line) {
                fputcsv($csvFile, [
                    $key + 1,
                    $line->tuition_period_name,
                    $line->term_name,
                    $line->brand_code,
                    $line->brand_name,
                    $line->tuition_period_start_date,
                    $line->tuition_period_end_date,
                    $line->student_code,
                    $line->student_name,
                    $line->kithu,
                    $line->fee_type,                    
                    $line->subject_code,
                    $line->subject_name,
                    $line->status_name,
                    $line->approved_by, 
                    $line->created_at,
                ]);
            }
            fclose($csvFile);
    
            return response()->download($filePath)->deleteFileAfterSend(true);
        } catch (\Throwable $th) {
            Log::error($th);
            return ResponseBuilder::Fail("Có lỗi xảy ra!");
        }
    }

    public function cancelStudentSubjectTuition (Request $request) {
        $subjectPeriodId = $request->id ?? null;
        $tuitionPeriodId = $request->tuition_period_id ?? null;
        $studentCode = $request->student_code ?? null;
        $subjectCode = $request->subject_code ?? null;

        $period = TuitionPeriod::where('id', $tuitionPeriodId)->first();
        if (!$period) {
            return ResponseBuilder::Fail('Đợt thu học phí không tồn tại!');
        }
        if ($period->status !== TuitionPeriod::PERIOD_STATUS_IN_PROGRESS) {
            return ResponseBuilder::Fail('Bạn không thể thực hiện thao tác vào thời điểm này!');
        }
        $tuitionPeriodSubject = TuitionPeriodSubject::where('id', $subjectPeriodId)
            ->where('tuition_period_id', $tuitionPeriodId)
            ->where('student_code', $studentCode)
            ->where('subject_code', $subjectCode)
            ->first();
        if (!$tuitionPeriodSubject) {
            return ResponseBuilder::Fail('Không tìm thấy thông tin học phí của sinh viên!');
        }

        try {
            DB::beginTransaction();
            $tuitionPeriodSubject->status = TuitionPeriodSubject::SUBJECT_DEBT_STATUS_CANCEL; // Đã huỷ

            // Huỷ công nợ học phí của sinh viên
            $studentSubjectDebt = StudentDebt::where('tuition_period_subject_id', $tuitionPeriodSubject->id)
                ->where('user_code', $studentCode)
                ->update([
                    'status' => StudentDebt::STATUS_CANCELLED, // Đã huỷ
                ]);
            if (!$studentSubjectDebt) {
                DB::rollBack();
                return ResponseBuilder::Fail('Lỗi khi huỷ công nợ học phí của sinh viên!');
            }

            if ($tuitionPeriodSubject->save()) {
                ActionLog::create([
                    'object'        => 'tuition_period',
                    'auth'          => auth()->user()->user_login,
                    'action'        => 'delete',
                    'description'   => "Xóa môn $subjectCode của sinh viên $studentCode khỏi đợt thu học phí $tuitionPeriodId" ,
                    'object_id'     => "",
                    'data_changed'  => "",
                    'ip'            => $request->getClientIp(),
                ]);
                DB::commit();
                return ResponseBuilder::Success([], "Xóa thành công!");
            }
            DB::rollBack();
            return ResponseBuilder::Fail("Lỗi khi huỷ phí môn học của sinh viên!");
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error($th);
            return ResponseBuilder::Fail("Có lỗi xảy ra!");
        }
    }
}