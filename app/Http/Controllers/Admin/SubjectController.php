<?php

namespace App\Http\Controllers\Admin;

use App\Models\Fu\Subject;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Fu\Prerequisite;
use Illuminate\Support\Facades\DB;
use App\Repositories\Admin\SubjectRepository;
use Illuminate\Support\Arr;
use App\Models\SubjectUpdateAble;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ChangeSubjectStudentImport;
use App\Imports\MienGiamImport;
use App\Models\Fu\Course;

use App\Utils\ResponseBuilder;
use Illuminate\Support\Facades\Log;

class SubjectController extends Controller
{
    private $subjectRepository;
    public function __construct(SubjectRepository $subjectRepository)
    {
        $this->subjectRepository = $subjectRepository;
    }

    public function getSubjectOnline(Request $request)
    {
        $subject_online = Subject::getListSubjectOnline(true);
        $subject = Subject::whereIn('subject_code', $subject_online)->orderBy('id', 'desc')->get();

        return $this->res('success', 'Get data success', $subject);
    }


    public function getCourseAjax(Request $request)
    {
        try {
            $limit = 15;
            if (intval($request->get('unlimit')) == 1) {
                $limit = 10000;
            }

            $courseTermId = $request->get('course_term_id', null);
            $course = Course::select([
                'course.id',
                'course.subject_id',
                'course.term_id',
                'course.psubject_code as subject_code',
                'course.psubject_name as subject_name',
                'course.syllabus_name as syllabus_name',
            ]);

            if ($courseTermId != null) {
                $course->where('course.term_id', $courseTermId);
            }

            $course->where(function ($query) use ($request) {
                $query->where('course.psubject_name', 'LIKE', ('%' . trim($request->get('key_word')) . '%'));
                $query->orWhere('course.psubject_code', 'LIKE', ('%' . trim($request->get('key_word')) . '%'));
            });
            $subjests = $course->limit($limit)->orderBy('course.id', 'DESC')->get();
            return $subjests;
        } catch (\Exception $e) {
            Log::error($e);
            return [];
        }
    }

    public function getSubjectsAjax(Request $request)
    {
        try {
            $limit = 15;
            if (intval($request->get('unlimit')) == 1) {
                $limit = 10000;
            }

            $subjects = Subject::select([
                'subject.id',
                'subject.id as subject_id',
                'subject.subject_code as subject_code',
                'subject.subject_name as subject_name'
            ]);

            $subjects->where(function ($query) use ($request) {
                $query->where('subject.subject_name', 'LIKE', ('%' . trim($request->get('key_word')) . '%'));
                $query->orWhere('subject.subject_code', 'LIKE', ('%' . trim($request->get('key_word')) . '%'));
            });
            $subjests = $subjects->limit($limit)->orderBy('subject.id', 'DESC')->get();
            return $subjests;
        } catch (\Exception $e) {
            Log::error($e);
            return [];
        }
    }

    public function getSubjectRequired(Request $request)
    {
        $listSubject = Prerequisite::distinct(['subject_code'])->paginate($request->get('per_page'), ['subject_code', 'subject_name', 'agree']);
        foreach ($listSubject as $key => $subject) {
            $subject->prerequisite = Prerequisite::where('subject_code', $subject->subject_code)->get(['id', 'subject_code_require', 'subject_name_require']);
        }
        return $listSubject;
    }

    public function ConfirmSubjectRequired(Request $request)
    {
        $agree = $request->agree; // 0 1 duyet/bo duyet
        $subject_code = $request->subject_code;
        $agree = Prerequisite::where('subject_code', $subject_code)->update([
            'agree' => $agree
        ]);
        if ($agree) {
            return response()->json([
                'status' => '200',
                'message' => 'Cập nhật thành công'
            ]);
        }

        return response()->json([
            'status' => '200',
            'message' => 'Cập nhật không thành công'
        ]);
    }

    public function deleteSubjectRequired(Request $request)
    {
        // delete from prerequisite where subject_code='$subject_code'
        $subject_code = $request->subject_code;
        if ($subjectRequired = Prerequisite::where('subject_code', $subject_code)->delete()) {
            return response()->json([
                'status' => '200',
                'message' => 'Đã xoá môn'
            ]);
        }
    }

    public function checkSubjectExist(Request $request)
    {
        if ($subjectCode = Subject::where('subject_code', $request->subject_code)->first()) {
            return response()->json([
                'status' => '200',
                'message' => 'Môn tồn tại'
            ]);
        }

        return response()->json([
            'status' => '500',
            'message' => 'Môn không tồn tại'
        ]);
    }

    public function createSubjectRequired(Request $request)
    {
        if ($parent_subject = Subject::where('subject_code', $request->parent_code)->first()) {
            $childSubjects = $request->child_subjects;
            $listChild = Subject::whereIn('subject_code', $childSubjects)->get(['*']);
            $now = Carbon::now()->format('Y-m-d H:i:s');
            $count = 0;
            DB::beginTransaction();
            try {
                foreach ($listChild as $key => $subject) {
                    if (Prerequisite::upsert([
                        "subject_code" => $parent_subject->subject_code,
                        "subject_name" => $parent_subject->subject_name,
                        "subject_code_require" => $subject->subject_code,
                        "subject_name_require" => $parent_subject->subject_name,
                        "passed" => 0,
                        "pull_insert" => '0000-00-00 00:00:00',
                        "pull_last_update" => $now
                    ], ["subject_code"])) {
                        $count += 1;
                    }
                }
                if ($count == count($listChild)) {
                    DB::commit();
                    return response()->json([
                        'status' => '200',
                        'message' => 'Thêm mới thành công'
                    ]);
                }
            } catch (\Exception $e) {
                DB::rollBack();
                return $e;
            }
        }
        return response()->json([
            'status' => '500',
            'message' => 'Thêm mới thất bại'
        ]);
    }
    public function SyllabusListSubject(Request $request)
    {
        return $this->subjectRepository->list($request->per_page, [
            'department' => Arr::get($request->all(), 'department', null),
            'status' => Arr::get($request->all(), 'status', null),
            'subject_type' => Arr::get($request->all(), 'subject_type', null),
            'search' => Arr::get($request->all(), 'search', null)
        ]);
    }

    public function getSubjectTypes(Request $request)
    {
        try {
            $subject_types_config = (array) config('education_system')->subject_types;
            $subject_types = [];
            foreach ($subject_types_config as $id => $type) {
                $subject_types[] = [
                    'id' => $id,
                    'type' => $type['code'],
                    'name' => $type['name']
                ];
            }
            return ResponseBuilder::Success($subject_types);
        } catch (\Throwable $th) {
            return ResponseBuilder::Fail($th->getMessage(), [], 500);
        }
    }

    public function SyllabusListDepartment(Request $request)
    {
        return $this->subjectRepository->listOfDepartment();
    }

    public function syllabusPlanDetai($subject_id, $syllabus_id)
    {
        return $this->subjectRepository->syllabusPlanDetai($subject_id, $syllabus_id);
    }

    public function syllabusSubjectDetail(Request $request, $id)
    {
        return $this->subjectRepository->syllabusSubjectDetail($id);
    }

    public function syllabusSubjectAdd(Request $request)
    {
        return $this->subjectRepository->syllabusSubjectAdd($request);
    }

    public function syllabusClass(Request $request, $subject_id, $term_id)
    {
        return $this->subjectRepository->syllabusClass($subject_id, $term_id);
    }

    public function SubjectReplaceList(Request $request)
    {
        $subjects = SubjectUpdateAble::distinct()
            ->join('subject', 'subject.subject_code', 'subject_update_able.old_subject_code')
            ->paginate($request->per_page, ['old_subject_code', "subject.subject_name as old_subject_name"]);
        foreach ($subjects as $key => &$subject) {
            $subject->list_replace = SubjectUpdateAble::join(
                'subject',
                'subject.subject_code',
                'subject_update_able.new_subject_code'
            )
                ->where('old_subject_code', $subject->old_subject_code)
                ->get(['new_subject_code', "subject.subject_name as new_subject_name"]);
        }
        return $subjects;
    }

    public function SubjectReplaceDelete(Request $request)
    {
        if (SubjectUpdateAble::where([
            'old_subject_code' => $request->old_subject_code,
            'new_subject_code' => $request->new_subject_code
        ])->delete()) {
            return response()->json([
                "status" => "success",
                "message" => "Xoá môn thay thế thành công"
            ]);
        }

        return response()->json([
            "status" => "erorr",
            "message" => "Xoá môn thay thế không thành công"
        ]);
    }

    public function SubjectReplaceAdd(Request $request)
    {
        $subjectsCode = $request->new_subjects_code_list;
        $parentSubjectCode = Subject::where('subject_code', $request->old_subject_code)->first();
        if (!$parentSubjectCode) {
            return response()->json([
                "status" => "error",
                "message" => "Mã môn(Parent) không tồn tại"
            ]);
        }
        $listSubjects = Subject::whereIn('subject_code', $subjectsCode)->get(['*']);
        if (count($listSubjects) != count($subjectsCode)) {
            return response()->json([
                "status" => "error",
                "message" => "Mã môn không tồn tại"
            ]);
        }
        DB::beginTransaction();
        try {
            $subject  = [];
            foreach ($listSubjects as $key => $value) {
                SubjectUpdateAble::create([
                    "old_subject_code" => $parentSubjectCode->subject_code,
                    "new_subject_code" => $value->subject_code,
                    "old_skill_code" => $parentSubjectCode->skill_code,
                    "new_skill_code" => $value->skill_code,
                    "old_subject_name" => $parentSubjectCode->subject_name,
                    "new_subject_name" => $value->subject_name,
                    "created_at" => Carbon::now()->format('Y-m-d H:i:s'),
                    "updated_at" => Carbon::now()->format('Y-m-d H:i:s'),
                ]);
            }
            // if (count($subject) > 0) {
            //     SubjectUpdateAble::insert($subject);
            // }
            DB::commit();
            return response()->json([
                "status" => "success",
                "message" => "Tạo môn thay thế thành công"
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return $e;
        }
        // SELECT count(1) FROM subject where subject_code='$subject_code check exist ma mon
        // insert to SubjectUpdateAble
        // update query
        // update subject_update_able a, subject b set a.new_skill_code = b.skill_code where a.new_subject_code = b.subject_code
        // update subject_update_able a, subject b set a.old_skill_code = b.skill_code where a.old_subject_code = b.subject_code
    }

    public function deleteSubjectReplace(Request $request) {}

    public function getSubjectExempted(Request $request)
    {
        $per_page = Arr::get($request->all(), 'per_page', 20);
        $student_code = Arr::get($request->all(), 'student_code', null);
        $term_id = Arr::get($request->all(), 'term', null);
        return $this->subjectRepository->getSubjectsExempted($per_page, $student_code, $term_id);
    }

    public function deleteSubjectExempted(Request $request)
    {
        $mgtt_id = $request->id;
        return $this->subjectRepository->deleteSubjectExempted($mgtt_id);
    }

    public function importSubjectExempted(Request $request)
    {
        $file = $request->file('file');
        DB::beginTransaction();
        try {
            $import = new MienGiamImport($request->user());
            Excel::import($import, $file);
            DB::commit();
            if ($import->getValidate()) {
                return response()->json([
                    'message' => $import->getValidate(),
                    'status' => 500
                ]);
            }
            return response()->json([
                'message' => 'Imprort thành công',
                'status' => 200
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => $e->getMessage(),
                'status' => 500
            ]);
        }
    }

    public function handleSubmitImportSubjectEng(Request $request)
    {
        return $this->subjectRepository->handleSubmitImportSubjectEng($request);
    }

    public function handleSubmitImportSubjectCredits(Request $request)
    {
        return $this->subjectRepository->handleSubmitImportSubjectCredits($request);
    }

    public function importSubjects(Request $request)
    {
        return $this->subjectRepository->importSubjects($request);
    }

    public function syllabusSubjectEdit(Request $request)
    {
        return $this->subjectRepository->syllabusSubjectEdit($request);
    }

    public function handleSaveSyllabus(Request $request)
    {
        return $this->subjectRepository->handleSaveSyllabus($request);
    }

    public function handleDeleteSyllabus(Request $request)
    {
        return $this->subjectRepository->handleDeleteSyllabus($request);
    }

    public function ImportPlanByFileExcel(Request $request)
    {
        return $this->subjectRepository->ImportPlanByFileExcel($request);
    }

    public function handleEditGradeGroup(Request $request)
    {
        return $this->subjectRepository->handleEditGradeGroup($request);
    }

    public function handleEditGrades(Request $request)
    {
        return $this->subjectRepository->handleEditGrades($request);
    }

    public function handleEditSyllabusPlan(Request $request)
    {
        return $this->subjectRepository->handleEditSyllabusPlan($request);
    }

    public function getListSubject(Request $request)
    {
        return $this->subjectRepository->getListSubject($request);
    }

    public function getChangeSubjectStudent(Request $request)
    {
        // $curriculum_id = Arr::get($request->all(), 'curriculum_id', null);
        return $this->subjectRepository->getChangeSubjectStudent($request);
    }

    public function ChangeSubjectStudentAdd(Request $request)
    {
        $old_subject = Subject::where('subject_code', $request->old_subject)->orWhere('skill_code', $request->old_subject)->first();
        $new_subject = Subject::where('subject_code', $request->new_subject)->orWhere('skill_code', $request->new_subject)->first();
        $subjects_able = SubjectUpdateAble::join(
            'subject',
            'subject.subject_code',
            'subject_update_able.new_subject_code'
        )
            ->where('old_skill_code', $old_subject->skill_code)
            ->where('new_skill_code', $new_subject->skill_code)
            ->get()->toArray();
        if (!$subjects_able || count($subjects_able) == 0) {
            return response()->json([
                'message' => "Môn thay thế không hợp lệ!",
                'status_code' => 500,
            ], 200);
        };
        $result = $this->subjectRepository->ChangeSubjectStudentAdd(
            $request->user_code,
            $request->old_subject,
            $request->new_subject,
            $request->number_decide,
            $request->user()
        );
        return response()->json([
            'message' => $result['message'],
            'status_code' => $result['status'],
        ], 200);
    }

    public function ChangeSubjectStudentImport(Request $request)
    {
        DB::beginTransaction();
        try {
            $import = new ChangeSubjectStudentImport($request->user());
            Excel::import($import, $request->file('file'));
            DB::commit();
            if (count($import->getValidate()) > 0) {
                $message = "";
                foreach ($import->getValidate() as $inValid) {
                    $message .= $inValid . " , ";
                }
                return response()->json([
                    'message' => $message,
                    'status_code' => 500
                ], 200);
            }
            return response()->json([
                'message' => "Import thành công",
                'status_code' => 200
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateNumberStudent(Request $request)
    {
        return $this->subjectRepository->updateNumberStudent($request);
    }

    public function deleteAlternativeSubject(Request $request)
    {
        return $this->subjectRepository->deleteAlternativeSubject($request);
    }

    public function downloadSubject(Request $request)
    {
        $data =  $this->subjectRepository->downloadSubject($request);

        $file_name = 'danh-sach-mon-hoc.csv';
        $filePath = storage_path('app/' . $file_name);

        // Ghi dữ liệu vào file CSV
        $csvFile = fopen($filePath, 'w');

        // Thêm BOM UTF-8 để tránh lỗi font khi mở bằng Excel
        fprintf($csvFile, chr(0xEF) . chr(0xBB) . chr(0xBF));
        $header = [
            'ID',
            'Mã môn',
            'Tên môn',
            'Mã chuyển đổi',
            'Số tín chỉ',
            'Số lượng sinh viên tối đa',
            'Số lượng sinh viên tối thiểu',
            'Loại môn học',
            'Bộ môn'
        ];
        
        fputcsv($csvFile, $header);
        foreach ($data as $key => $line) {
            fputcsv($csvFile, [
                $line->id,
                $line->subject_code,
                $line->subject_name,
                $line->skill_code,
                $line->num_of_credit,
                $line->max_student,
                $line->min_student,
                $line->subject_type_name,
                $line->department_name
            ]);
        }
        fclose($csvFile);

        return response()->download($filePath)->deleteFileAfterSend(true);
    }

    public function getGDQPSubjects(Request $request)
    {
        return $this->subjectRepository->getGDQPSubjects($request);
    }

    public function getSubjectsForGraduation(Request $request)
    {
        return $this->subjectRepository->getSubjectsForGraduation($request);
    }

    public function importSubjectsForGraduation(Request $request)
    {
        return $this->subjectRepository->importSubjectsForGraduation($request);
    }

    public function deleteSubjectsForGraduation(Request $request, $id)
    {
        return $this->subjectRepository->deleteSubjectsForGraduation($request, $id);
    }
}
