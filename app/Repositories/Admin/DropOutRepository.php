<?php


namespace App\Repositories\Admin;


use App\Imports\DropOutImport2;
use App\Models\Dra\StudentSubject;
use App\Models\Fu\GroupMember;
use App\Models\Fu\Term;
use App\Models\Fu\DecisionUser;
use App\Models\Fu\Decision;
use App\Models\Sna\MonthlyStatusReport;
use App\Models\Sna\TermlyStatusReport;
use App\Models\T7\CourseResult;
use App\Models\T7\AcademicDecisionManagement;
use App\Models\T7\AcademicDecisionStudents;
use App\Repositories\BaseRepository;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use App\Jobs\ImportDropoutFile;
use App\Models\Dra\StudentHistory;
use App\Models\Fu\User;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;
use App\Repositories\Admin\StudentStatusLogsRepository;

class DropOutRepository extends BaseRepository
{
    protected $studentStatusLogsRepository;
    public function __construct(StudentStatusLogsRepository $studentStatusLogsRepository) {
        $this->studentStatusLogsRepository = $studentStatusLogsRepository;
    }
    
    public function getModel()
    {
        return AcademicDecisionManagement::class;
    }

    public function index()
    {

        $mesageCache = Cache::get('dropdown_import_file_message');
        $message = $mesageCache ?? "";
        $status = "";
        if (Cache::has('dropdown_import_file')) {
            $message = 'Tồn tại tiến trình import file dropout, vui lòng chờ tiến trình import file dropout hoàn thành!';
            $status = "warning";
        } 
        if(Cache::has('dropdown_import_file_message')){
            $message = Cache::get('dropdown_import_file_message');
            $status = "danger";
        }
        if (Cache::has('dropdown_import_file_success')) {
            $message = Cache::get('dropdown_import_file_success');
            $status = "success";
        }
        $menu = [
            ['name' => 'Nhập học (DH)', 'link' => 'DH_1'],
            ['name' => 'Tạm nghỉ (TN)', 'link' => 'TN_1'],
            ['name' => 'Bỏ học (BH)', 'link' => 'BH_1'],
            ['name' => 'Đã tốt nghiệp (TNG)', 'link' => 'TNG_1'],
        ];

        $terms = $this->getTerms();

        return $this->view('dropout.index', [
            'menu' => $menu,
            'terms' => $terms,
            'status' => $status,
            'message' => $message
        ]);
    }

    public function store($request)
    {
        try
        {
            $date_affected = Carbon::createFromDate($request->date_affected);
            return $this->addStudentDecisionStatusCode($request, $this->statusCode($request->type), $date_affected);
        }
        catch (\Throwable $th)
        {
            Log::error(`Import dropout file error: \n` . $th);
            return response([
                'result' => 0,
                'message' => $th->getMessage(). " / "  . $th->getFile() . " / " .  $th->getLine()
            ], 500);
        }
    }

    public function statusCode($type)
    {
        $array = [
            "DH_1" => ['id' => '1', 'member_status' => '0', 'code' => 'DH', 'object_name' => 'capnhat_danghoc', 'action' => 'capnhat_danghoc', 'description' => 'Cập nhật sinh viên đang học'],
            "TN_1" => ['id' => '3', 'member_status' => '0', 'code' => 'TN', 'object_name' => 'capnhat_tamnghi', 'action' => 'capnhat_tamnghi', 'description' => 'Cập nhật sinh viên tạm nghỉ'],
            "BH_1" => ['id' => '4', 'member_status' => '0', 'code' => 'BH', 'object_name' => 'capnhat_bohoc' , 'action' => 'capnhat_bohoc', 'description' => 'Cập nhật sinh viên hỏ học'],
            "TNG_1" => ['id' => '7', 'member_status' => '0', 'code' => 'TNG', 'object_name' => 'capnhat_topnghiep', 'action' => 'capnhat_topnghiep', 'description' => 'Cập nhật tốt nghiệp sinh viên'],
            "BTH_1" => ['id' => '8', 'member_status' => '0', 'code' => 'BTH', 'object_name' => 'capnhat_buocthoihoc', 'action' => 'capnhat_buocthoihoc', 'description' => 'Cập nhật sinh viên buộc thôi học'],
        ];
        return $array[$type];
    }

    public function updateUserStudy($request, $status, $date_affected, $users, $staff_user_login = "")
    {

        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', '600');
        ini_set("pcre.backtrack_limit", "20000000");

        if (Cache::has('dropdown_import_file')) {
            Cache::put('dropdown_import_file_message', "Tồn tại tiến trình import file dropout, vui lòng chờ tiến trình import file dropout hoàn thành!", 1000);
            return 0;
        } else {
            Cache::put('dropdown_import_file', 1, 18000);
        }
        DB::beginTransaction();
        $students = [];
        try {
            foreach ($users as $student_code) {
                $students[] = $student_code;
                $now_term = Term::where('endday', '>=', Carbon::now())->first();
                $user = $this->updateUser($student_code, $status, $request, $staff_user_login);
                $this->createMonthlyStatusReport($user, $date_affected, $status);
                $this->createTermlyStatusReport($user, $request, $status);
                $this->logDraStudentHistory($user->user_login, $status['action'], $status['description'], $user->user_code, $now_term->id, $user->study_status, $status['code'], $staff_user_login);
                $this->systemLog($status['object_name'], $status['action'], $status['description'].$user->user_login, $user->user_login, 0, 0, "", "", "", 0, 0, $staff_user_login);
            }
            
            DB::commit();
            Cache::put('dropdown_import_file_success', "Tiến trình import file của người dùng $staff_user_login đã hoàn thành! Vui lòng kiểm tra lại kết quả.", 5000);
        } catch (\Exception $exception) {
            Cache::put('dropdown_import_file_message', "Có lỗi xảy ra. Đề nghị đào tạo kiểm tra lại!\n" . json_encode($students), 2000);
            DB::rollback();
            Log::error("-------------- start err updateUserStudy ----------------");
            Log::error($students);
            Log::error($exception); 
            Log::error("-------------- end err updateUserStudy ----------------");
        }
        unset($users);
        Cache::forget('dropdown_import_file');
    }

    public function addStudentDecisionStatusCode($request, $status, $date_affected)
    {
        $validator = Validator::make($request->all(), [
            'users' => 'required',
            'so_quyet_dinh' => 'required',
            'nguoi_ky' => 'required',
            'drop_out_date' => 'required',
            'quyet_dinh_tu' => 'required',
            'date_affected' => 'required',
        ], [
            'users.required' => 'Danh sách sinh viên không được để trống',
            'so_quyet_dinh.required' => 'Số quyết định không được để trống',
            'nguoi_ky.required' => 'Người ký không được để trống',
            'drop_out_date.required' => 'Ngày ký không được để trống',
            'quyet_dinh_tu.required' => 'Quyết định từ không được để trống',
            'date_affected.required' => 'Ngày có hiệu lực không được để trống',
        ]);

        if ($validator->fails()) {
            return redirect(url()->previous())->withErrors($validator)->withInput();
        }

        if (!$users = $this->importDataFromFile($request->users)) {
            return $this->redirectWithStatus('danger', 'Không có sinh viên nào để import hoặc file tải lên bị lỗi', url()->previous());
        }
        DB::beginTransaction();
        $termDetail = Term::find($request->term_id);
        /* Ẩn phần này vì chưa có storage để up file */
        if ($status['code'] == 8) {
            $fileDecision = $request->file('file') != null ? $this->uploadFileDecisionPdf($request->file('file'), $request->so_quyet_dinh, $termDetail->term_name) : "";
            $fileName = $request->file('file') != null ? $request->file('file')->getClientOriginalName() : "";
            $typeDecision = Decision::getTypeDecision($status['code']);
        }
        
        try {
            $drop = $this->createAcademicDecisionManagement($request);
            foreach ($users as $item) {
                // Cập nhập trạng thái sinh viên
                $user = $this->updateUser($item, $status, $request);
                // Cập nhập lại bảng điểm
                $this->updateT7CourseResult($user, $status);
                // Log trạng thái thay đổi
                $this->createMonthlyStatusReport($user, $date_affected, $status);
                $this->createTermlyStatusReport($user, $request, $status);
                // Cập nhập trạng Thái sinh viên trong lớp
                $this->updateStudentSubject($user, $status, $request);
                $this->logDraStudentHistory($user->user_login, $status['code'], $status['code']);
                $this->createAcademicDecisionStudent($drop, $user);
                // Ghi log
                $this->systemLog($status['object_name'], $status['action'], $status['description'].$user->user_login, $user->user_login);
            }
            
            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();
            Log::error($exception);
            return $this->redirectWithStatus('danger', 'Dữ liệu không đúng định dạng, huỷ bỏ quá trình import', url()->previous());
        }

        return $this->redirectWithStatus('success', 'Tạo mới thành công!', route('admin.dropout'));
    }

    public function updateUser($student_code, $status, $request, $staff_user_login = null)
    {
        try {
            $this->studentStatusLogsRepository->createStudentStatusLogs($student_code, $status['id'], $request, $staff_user_login);
            $user = User::where('user_code', $student_code)->firstOrFail();
            if ($user->study_status == 0 && $status['code'] == "DH") {
                $date_affected = $request->date_affected ?? Carbon::now();
                $user->admission_date = $date_affected;
            }
            $user->study_status = $status['id'];
            $user->study_status_code = $status['code'];
            $user->save();
            return $user;
        } catch (\Throwable $th) {
            Log::error($th);
            throw new \Exception($th->getMessage());
        }

    }

    public function createMonthlyStatusReport($user, $date_affected, $status)
    {
        return MonthlyStatusReport::create([
            'student_login' => $user->user_login,
            'student_code' => $user->user_code,
            'month' => $date_affected->month,
            'year' => $date_affected->year,
            'status_id' => $status['id'],
            'curriculum_id' => $user->curriculum_id,
            'date_created' => now(),
            'locked' => 0,
            'is_new' => 0,
            'second_status_id' => 0,
            'startday' => now(),
            'endday' => now(),
        ]);
    }

    public function createTermlyStatusReport($user, $request, $status)
    {
        return TermlyStatusReport::create([
            'student_login' => $user->user_login,
            'student_code' => $user->user_code,
            'term_id' => $request->term_id ?? 0,
            'status_id' => $status['id'],
            'curriculum_id' => $user->curriculum_id,
            'date_created' => now(),
            'locked' => 0,
            'is_new' => 0,
            'second_status_id' => 0,
            'term_no' => 0,
        ]);
    }

    public function updateT7CourseResult($user, $status)
    {
        return CourseResult::where('student_login', $user->user_login)->update([
            'study_status' => $status['id'],
        ]);
    }

    public function updateGroupMember($user, $status, $request)
    {
        return GroupMember::where('member_login', $user->user_login)
            ->where('term_id', $request->term_id)
            ->update([
                'study_status' => $status['id'],
                'group_member_status' => $status['member_status'],
            ]);
    }

    public function updateStudentSubject($user, $status, $request)
    {
        return StudentSubject::where('student_login', $user->user_login)
            ->where('pass_term_id', $request->term_id)
            ->update([
                'study_status' => $status['id'],
            ]);
    }

    public function createAcademicDecisionManagement($request)
    {
        $array = $request->all();
        // $file = $request->file('file') != null ? $this->uploadFilePdf($request->file('file'), $array['so_quyet_dinh']) : "";
        $array['so_quyet_dinh'] = $array['so_quyet_dinh'] .'/' . $array['quyet_dinh_tu'];
        $array['file_name'] = '';
        $array['drop_type'] = $array['type'];
        $array['drop_user'] = Auth::user()->user_login;
        $array['date_created'] = now();
        $array['note'] = $array['note'] ?? '';
        $array['drop_out_date'] = $array['drop_out_date'] ?? now();

        return AcademicDecisionManagement::create($array);
    }

    public function uploadFilePdf($file, $no)
    {
        $fileName = $no . '-' . now()->format('d_m_y_h_i_s') . '.' . $file->getClientOriginalExtension();
        $this->uploadFile('drop_out', $file, $fileName);

        return $fileName;
    }

    public function uploadFileDecisionPdf($file, $no, $termName)
    {
        $fileName = $termName . '-' . $no . '-' . now()->format('d_m_y_h_i_s') . '.' . $file->getClientOriginalExtension();
        $this->uploadFile(('decision'), $file, $fileName);

        return $fileName;
    }

    public function createAcademicDecisionStudent($drop, $user, $interrupt_times = null)
    {
        return AcademicDecisionStudents::create([
            'drop_out_id' => $drop->id,
            'student_login' => $user->user_login,
            'interrupt_times' => $interrupt_times ?? Carbon::now()->toDateString(),
            'interrupt_status' => '',
            'reenroll_date' => now()->toDateString(),
        ]);
    }

    public function listDropOut($request)
    {
        $terms = $this->getTerms();
        $array = [
            'DH' => ['value' => 'DH', 'title' => 'Đang học'],
            'HL' => ['value' => 'HL', 'title' => 'Học lại'],
            'TN' => ['value' => 'TN', 'title' => 'Tạm nghỉ'],
            'BH' => ['value' => 'BH', 'title' => 'Bỏ học'],
            'CXL' => ['value' => 'CXL', 'title' => 'Chờ xếp lớp'],
            'CTN' => ['value' => 'CTN', 'title' => 'Chờ tốt nghiệp'],
            'TNG' => ['value' => 'TNG', 'title' => 'Đã tốt nghiệp'],
        ];
        $term_id = $request->term_id;
        $drop_type = $request->drop_type;
        $keyword = $request->keyword;
        $lists = AcademicDecisionManagement::with(['students:drop_out_id','term:id,term_name'])->when($keyword, function($query, $keyword) use ($term_id, $drop_type) {
            return $query->whereIn('id', AcademicDecisionStudents::join('academic_decision_management', 'academic_decision_management.id', 'academic_decision_students.drop_out_id')
                ->when($term_id, function ($query, $term_id) {
                    return $query->where('term_id', $term_id);
                })->when($drop_type, function ($query, $drop_type) {
                    return $query->where('drop_type', $drop_type);
                })->where('student_login', 'like', "%$keyword%")->select('drop_out_id')
                ->distinct()
                ->get());
        })->when($term_id, function ($query, $term_id) {
            return $query->where('term_id', $term_id);
        })->when($drop_type, function ($query, $drop_type) {
            return $query->where('drop_type', $drop_type);
        })
            ->orderBy('date_created', 'desc')
            ->paginate(15);

        return $this->view('dropout.list', [
            'terms' => $terms,
            'array' => $array,
            'lists' => $lists,
        ]);
    }

    public function viewDropOut($id)
    {
        $dropout = AcademicDecisionManagement::findOrFail($id);
        $dropout->load('students');
        $dropout->load('term:id,term_name');

        return $this->view('dropout.view', [
            'dropout' => $dropout,
        ]);
    }

    public function importDataFromFile($file)
    {
        $data = Excel::toArray(new DropOutImport2(), $file)[0];
        if (count($data) <= 1) {
            return false;
        }
        $user = [];
        foreach ($data as $key => $item) {
            $student_code = $item['ma_sinh_vien'] ?? null;
            if($student_code)   $user[] = $student_code;
        }
        return $user;
    }
}
