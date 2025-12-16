<?php

namespace App\Repositories\Admin;

use App\Exports\UsersExport;
use App\Exports\UsersExportNew;
use App\Http\Lib;
use App\Http\Middleware\Students\Authenticate as Authenticate2;
use App\Imports\DisciplineImport;
use App\Imports\UsersImport;
use App\Models\Dra\CurriCulum;
use App\Models\T7\CourseResult;
use App\Models\Fu\User;
use App\Models\Fu\UserDelete;
use App\Models\Fu\UserLevel;
use App\Events\StudentCreated;
use App\Repositories\BaseRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StudentUserTemplateExport;
use App\Exports\TeacherStaffUserTemplateExport;
use App\Models\SystemLog;
use App\Models\TranferT7Course;
use App\Models\Fu\GradeCreate;
use App\Models\KhoaNhapHoc;
use Illuminate\Support\Facades\Log;
use App\Models\Report\FZ\ListStudent;
use App\Models\StudentStatusLog;
use App\Utils\ResponseBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash as HashFacade;
use Illuminate\Support\Facades\Validator;
use \App\Imports\GuardiansImport;
use App\Models\PolicyObject;
use App\Models\PriorityObject;
use App\Models\Sms\Account;
use App\Models\Sms\TelecoNumber;

class UserRepository extends BaseRepository
{

    /**
     * get model
     * @return string
     */
    public function getModel()
    {
        return User::class;
    }

    public function index($request)
    {
        $keyword = $request->keyword;
        $role_id = $request->role;
        $study_id = $request->study_status;
        $khoa_nhap_hoc_id = $request->khoa_nhap_hoc;
        $khoa_nhap_hoc = KhoaNhapHoc::find($khoa_nhap_hoc_id); 
        $grade_create = $khoa_nhap_hoc ? $khoa_nhap_hoc->khoa : null;
        $users = User::where(function ($query) use ($keyword, $study_id, $role_id, $grade_create) {
            if ($keyword) {
                $query->where(function ($query) use ($keyword) {
                    $query->where('user_login', 'like', "%$keyword%")
                        ->orWhere(DB::raw('CONCAT(user_surname," ",user_middlename," ", user_givenname)'), 'like', "%$keyword%")
                        ->orWhere('user_code', 'like', "%$keyword%");
                });
            }
            if ($role_id) {
                $query->where('user_level', $role_id);
            }
            if ($study_id) {
                $query->where('study_status', $study_id);
            }
            if ($grade_create) {
                $query->where('grade_create', $grade_create);
            }
        });

        $users = $users->orderBy('id', 'desc')->paginate(10);
        $khoa_nhap_hoc = KhoaNhapHoc::orderBy('id', 'desc')->get();
        return view('admin_v1.user.manager', [
            'users' => $users,
            'roles' => $this->getAllRole(),
            'study_status' => $this->getAllStudyStatus(),
            'khoa_nhap_hoc' => $khoa_nhap_hoc,
        ]);
    }

    /**
     * @author Dev
     * @since 15/11/2023
     *
     * @param Illuminate\Http\Request $request
     *
     * @return Blade;
     */
    public function createSingleUser($request)
    {
        if (auth()->user()->user_level != 1) {
            return redirect('/');
        }
        $khoa_nhap_hoc = GradeCreate::orderBy('term_id', 'desc')->orderBy('id', 'desc')->get();
        $roles = UserLevel::where('number', '!=', 1)->get();
        return view('admin_v1.user.create', [
            'roles' => $roles,
            'khoa_nhap_hoc' => $khoa_nhap_hoc,
        ]);

        return redirect()->route('admin.user')->with(['status' => ['type' => 'warning', 'messages' => 'Không tìm thấy người dùng này']]);
    }

    public function createUser($request)
    {
        $rules = [
            'user_code'      => ['required', 'regex:/^[a-zA-Z0-9_]+$/', 'unique:user,user_code'],
            'user_email'      => 'required|email|unique:user,user_email',
            'user_surname'    => 'required',
            'user_middlename' => 'required',
            'user_givenname'  => 'required',
            'user_DOB'        => 'required|date|before_or_equal:today',
            'user_address'    => 'required',
            'user_telephone'  => 'required',
            'gender'     => 'required|in:0,1',
            'user_level'      => 'required|in:1,2,3,4',
            'grade_create'    => 'required',
        ];
        $messages = [
            'user_code.required'      => 'Mã sinh viên không được bỏ trống',
            'user_code.unique'        => 'Mã sinh viên đã tồn tại',
            'user_code.regex'         => 'Mã sinh viên chỉ được chứa chữ không dấu, số và dấu gạch dưới',
            'user_email.required'      => 'Email không được bỏ trống',
            'user_email.unique'        => 'Email đã tồn tại',
            'user_email.email'         => 'Email không đúng định dạng',
            'user_surname.required'    => 'Họ không được bỏ trống',
            'user_middlename.required' => 'Tên đệm không được bỏ trống',
            'user_givenname.required'  => 'Tên không được bỏ trống',
            'user_DOB.required'        => 'Ngày sinh không được bỏ trống',
            'user_DOB.date'            => 'Ngày sinh không hợp lệ',
            'user_DOB.before_or_equal' => 'Ngày sinh không được lớn hơn ngày hiện tại',
            'user_address.required'    => 'Địa chỉ không được bỏ trống',
            'user_telephone.required'  => 'Số điện thoại không được bỏ trống',
            'user_level.required'      => 'Quyền truy cập không được bỏ trống',
            'user_level.in'            => 'Quyền truy cập không hợp lệ',
            'grade_create.required'    => 'Khóa nhập học không được bỏ trống',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput($request->all());
        }

        $dataInsert = $request->only([
            "user_code",
            "old_user_code",
            "user_email",
            "user_surname",
            "user_middlename",
            "user_givenname",
            "user_DOB",
            "user_address",
            "gender",
            "user_telephone",
            "user_level",
            "grade_create",
            "dantoc",
            "cmt",
            "noicap"
        ]);

        $dataInsert['user_login'] = $dataInsert['user_code'];
        $dataInsert['study_status'] = 0;
        $dataInsert['study_status_code'] = '';
        $dataInsert['user_pass'] = HashFacade::make('123@123');
        $dataInsert['created_at'] = Carbon::now();
        $dataInsert['updated_at'] = Carbon::now();

        DB::beginTransaction();
        try {
            $newUser = User::create($dataInsert);

            // Trigger StudentCreated event if user_level = 3 (sinh viên)
            if ($newUser->user_level == 3) {
                event(new StudentCreated(
                    $newUser->user_code,
                    $newUser->user_login,
                    0 // initial balance = 0
                ));

                $successMessage = 'Tạo mới thành công! Đã tự động tạo ví cho sinh viên.';
            } else {
                $successMessage = 'Tạo mới thành công!';
            }

            DB::commit();
            return redirect()->route('admin.user.edit', ['id' => $newUser->id])->with(['status' => ['type' => 'success', 'messages' => $successMessage]]);
        } catch (\Throwable $th) {
            Log::error($th);
            DB::rollBack();
            return back()->withErrors([$th->getMessage()])->withInput($request->all());
        }
    }

    public function edit($id)
    {
        $owner_account = false;
        if (auth()->user()->id == $id) {
            $owner_account = true;
        }
        $user = User::find($id);
        if ($user) {
            $roles = $this->getAllRole();

            // Lấy thông tin bổ sung cho sinh viên (user_level = 3)
            $additionalData = [
                'accounts' => collect(),
                'priorityObjects' => collect(),
                'policyObjects' => collect(),
            ];
            if ($user->user_level == 3) {
                $additionalData = $this->getStudentAdditionalInfo($user->user_code);
            }

            return view('admin_v1.user.edit', [
                'user' => $user,
                'roles' => $roles,
                'owner_account' => $owner_account,
                'additionalData' => $additionalData,
            ]);
        }

        return redirect()->route('admin.user')->with(['status' => ['type' => 'warning', 'messages' => 'Không tìm thấy người dùng này']]);
    }

    private function getStudentAdditionalInfo($studentCode)
    {

        $policyObjectTypes = PolicyObject::getPolicyTypes();
        $policyObjectFrequencies = PolicyObject::getSupportFrequencies();
        $priorityTypes = PriorityObject::getPriorityTypes();
        // Lấy thông tin từ bảng account (thông tin bố/mẹ và số điện thoại)
        $accounts = Account::where('student_code', $studentCode)
            ->select('phone', 'owner_type', 'owner_name', 'relationship')
            ->get();

        // Lấy thông tin đối tượng ưu tiên
        $priorityObjects = PriorityObject::where('status', 1)->where('student_code', $studentCode)
            ->select('priority_type', 'priority_description', 'priority_percentage', 'priority_amount', 'term_code', 'academic_year', 'valid_from', 'valid_to')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($priorityObject) use ($priorityTypes) {
                $priorityObject->priority_type_name = $priorityTypes[$priorityObject->priority_type] ?? '';
                return $priorityObject;
            });

        // Lấy thông tin chính sách
        $policyObjects = PolicyObject::where('status', 1)->where('student_code', $studentCode)
            ->select('policy_type', 'policy_description', 'support_percentage', 'support_amount', 'support_frequency', 'term_code', 'academic_year', 'valid_from', 'valid_to')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($policyObject) use ($policyObjectTypes, $policyObjectFrequencies) {
                $policyObject->policy_type_name = $policyObjectTypes[$policyObject->policy_type] ?? '';
                $policyObject->support_frequency_name = $policyObjectFrequencies[$policyObject->support_frequency] ?? '';
                return $policyObject;
            });
            
        return [
            'accounts' => $accounts,
            'priorityObjects' => $priorityObjects,
            'policyObjects' => $policyObjects,
        ];
    }

    public function store($request)
    {
        try {
            $student_code = $request->user_code;
            $listFieldUpdate = [
                'user_surname' => $request->user_surname,
                'user_middlename' => $request->user_middlename,
                'user_givenname' => $request->user_givenname,
                'user_DOB' => $request->user_DOB,
                'user_address' => $request->user_address,
                'gender' => $request->gender,
                'user_telephone' => $request->user_telephone,
                'grade_create' => $request->grade_create,
                'cmt' => $request->cmt,
                'noicap' => $request->noicap,
                'dantoc' => $request->dantoc,
                'user_level' => $request->user_level,
            ];
            if ($request->user_level == 1) {
                return back()->withErrors(['error' => 'Xin lỗi! Bạn không có quyền thực hiện!']);
            }

            $update = User::where('user_code', $student_code)->update($listFieldUpdate);
            if (!$update) {
                return back()->withErrors(['error' => 'Lưu thất bại!']);
            }

            $listUpdate = [];
            foreach ($listFieldUpdate as $key => $value) {
                $listUpdate[] = "{$key}: {$value}";
            }
            $strUpdate = implode(', ', $listUpdate);
            $strUpadte = "Cập nhập thông tin $student_code: " . $strUpdate;

            SystemLog::create([
                'actor' => auth()->user()->user_login,
                'object_name' => "user",
                'log_time' => now(),
                'action' => "update info",
                'description' => $strUpadte,
                'relation_login' => $student_code,
                'relation_id' => 0,
                'brief' => "update info",
                'from_ip' => request()->ip(),
                'nganh_cu' => '',
                'nganh_moi' => '',
                'ky_chuyen_den' => 0,
                'ky_thu_cu' => 0,
            ]);

            return redirect(url()->previous())->with(['status' => ['type' => 'success', 'messages' => 'Lưu thành công!']]);
        } catch (\Throwable $th) {
            Log::error($th);
            return redirect(url()->previous())->with(['status' => ['type' => 'warning', 'messages' => 'Lưu thất bại! Đã xảy ra lỗi.']]);
        }
    }

    public function lockUser($id)
    {
        $user = User::find($id);
        if ($user) {
            if ($user->learn_start_day == '0000-00-00') {
                $user->learn_start_day = '1990-01-01';
            }

            $userData = $user->toArray();

            DB::transaction(function () use ($userData, $id) {
                // Kiểm tra xem user đã tồn tại trong user_delete chưa
                $existingDeletedUser = UserDelete::where('user_login', $userData['user_login'])->first();

                if ($existingDeletedUser) {
                    // Nếu đã tồn tại, cập nhật thông tin mới nhất
                    $existingDeletedUser->update($userData);
                } else {
                    // Nếu chưa tồn tại, tạo mới
                    UserDelete::create($userData);
                }

                // Xóa user khỏi bảng users
                User::find($id)->delete();
            });

            return redirect()->route('admin.user')->with(['status' => ['type' => 'success', 'messages' => 'Khoá tài khoản thành công']]);
        }

        return redirect()->route('admin.user')->with(['status' => ['type' => 'warning', 'messages' => 'Khoá tài khoản thất bại']]);
    }

    /**
     * Unlock user - khôi phục user từ bảng user_delete
     *
     * @param string $userLogin
     * @return \Illuminate\Http\RedirectResponse
     */
    public function unlockUser($userLogin)
    {
        $deletedUser = UserDelete::where('user_login', $userLogin)->first();

        if (!$deletedUser) {
            return redirect()->route('admin.user')->with(['status' => ['type' => 'warning', 'messages' => 'Không tìm thấy tài khoản đã bị khóa']]);
        }

        $restoredUser = null;

        DB::transaction(function () use ($deletedUser, &$restoredUser) {
            // Kiểm tra xem user đã tồn tại trong bảng users chưa
            $existingUser = User::where('user_login', $deletedUser->user_login)->first();

            if ($existingUser) {
                // Nếu đã tồn tại, cập nhật thông tin từ user_delete
                $userData = $deletedUser->toArray();
                unset($userData['id']); // Loại bỏ id để tránh conflict
                $existingUser->update($userData);
                $restoredUser = $existingUser->fresh(); // Reload để có dữ liệu mới
            } else {
                // Nếu chưa tồn tại, tạo mới từ dữ liệu user_delete
                $userData = $deletedUser->toArray();
                unset($userData['id']); // Loại bỏ id để tránh conflict
                $restoredUser = User::create($userData);
            }

            // Xóa khỏi bảng user_delete
            $deletedUser->delete();
        });

        // Trigger StudentCreated event if restored user is a student
        if ($restoredUser && $restoredUser->user_level == 3) {
            event(new StudentCreated(
                $restoredUser->user_code,
                $restoredUser->user_login,
                0 // initial balance = 0
            ));
        }

        return redirect()->route('admin.user')->with(['status' => ['type' => 'success', 'messages' => 'Mở khóa tài khoản thành công']]);
    }

    public function export($request)
    {
        return Excel::download(new UsersExport($request), 'users.xlsx');
    }

    public function newExport($request)
    {
        ini_set("memory_limit", "-1");
        ini_set('max_execution_time', -1);
        return Excel::download(new UsersExportNew($request), 'users.xlsx');
    }

    // Download user import template based on user level
    public function downloadUserTemplate(Request $request)
    {
        $userLevel = (int)($request->get('user_level', 3));
        if ($userLevel === 3) {
            return Excel::download(new StudentUserTemplateExport(), 'user_import_template_student.xlsx');
        }
        return Excel::download(new TeacherStaffUserTemplateExport(), 'user_import_template_teacher_staff.xlsx');
    }

    public function countStatus()
    {
        $status = config('status')->trang_thai_hoc;
        $users = User::select(DB::raw('count(*) as value, study_status'))
            ->where('study_status', '!=', 0)
            ->where('user_level', 3)
            ->groupBy('study_status')
            ->get();
        $total = 0;
        foreach ($users as $user) {
            $user->label = $status[$user->study_status]['uid'];
            $user->title = $status[$user->study_status]['value'];
            $total += $user->value;
        }

        return $users;
    }

    public function profile($request)
    {
        $transfers = [];
        $action = $request->action;
        $user = User::where('user_code', $request->user_code)->first();
        if ($user) {
            $user->admission_date = $user->admission_date ? Carbon::createFromDate($user->admission_date)->format('d/m/Y') : '';
            $user->curriculum = CurriCulum::where('id', $user->curriculum_id)->first();
        }
        $checkTransferCampus = TranferT7Course::where('student_login', $user->user_login)->count();
        $student_status_logs = StudentStatusLog::leftJoin('term', 'student_status_logs.term_id', 'term.id')
            ->where('user_login', 'like', $request->user_code)
            ->orderBy('student_status_logs.id', 'DESC')->get([
                'student_status_logs.*',
                'term.term_name',
            ]);
        if ($action == 'chuyen_lich_su_11_ky') {
            $total_transfer = 0;
            $user_code_transfer = $request->user_code_transfer;
            $agree_transfer = $request->agree_transfer;
            $so_quyet_dinh = $request->so_quyet_dinh;
            $user_search = User::where('user_code', $user_code_transfer)->where('user_level', 3)->first();
            if (!$user_search) {
                return $this->redirectWithStatus('warning', 'Mã sinh viên không tồn tại');
            }

            $transfers = CourseResult::where('student_login', $user->user_login)->where('val', 1)->get();
            $transferOtherBases = TranferT7Course::where('student_login', $user->user_login)
                ->where('val', 1)
                ->get();
            if ($agree_transfer) {
                foreach ($transfers as $transfer) {
                    $check = CourseResult::where('student_login', $user_search->user_login)->where('groupid', $transfer->groupid)->count();
                    if (!$check) {
                        $transfer->student_login = $user_search->user_login;
                        $transfer->lastupdated = now();
                        $transfer->resit_date = now();
                        $transfer->final_date = now();
                        CourseResult::create($transfer->toArray());
                        $total_transfer++;
                    }
                }

                foreach ($transferOtherBases as $value) {
                    $checkTransferBase = TranferT7Course::query()
                        ->where('student_login', $user_search->user_login)
                        ->where('psubject_code', $value->psubject_code)
                        ->count();

                    if (!$checkTransferBase) {
                        $arrSave = $value->toArray();
                        $arrSave['student_login'] = $user_search->user_login;
                        if (isset($arrSave['id'])) {
                            unset($arrSave['id']);
                        }

                        TranferT7Course::create($arrSave);
                        $total_transfer++;
                    }
                }

                if ($total_transfer > 0) {
                    $this->systemLog('user', 'transfer', 'Chuyển lịch sử hoàn tất tới mã sinh viên ' . $user_search->user_code . ' ' . ($total_transfer) . ' môn, số quyết định ' . $so_quyet_dinh, $user->user_login, 0, 0, '', '', 'transfer_history');
                }

                return $this->redirectWithStatus('success', 'Chuyển lịch sử hoàn tất tới mã sinh viên ' . $user_search->user_code . ' ' . ($total_transfer) . ' môn', route('admin.profile', [
                    'user_code' => $user->user_code,
                ]));
            }

            return $this->view('profile', [
                'user' => $user,
                'checkTransfer' => ($checkTransferCampus > 0 ? true : false),
                'transfers' => $transfers,
                'transferOtherBases' => $transferOtherBases,
            ]);
        }

        return $this->view('profile', [
            'user' => $user,
            'checkTransfer' => ($checkTransferCampus > 0 ? true : false),
            'transfers' => $transfers,
            'transferOtherBases' => ($transferOtherBases ?? []),
            'student_status_logs' => $student_status_logs ?? [],
        ]);
    }

    //Create by Văn Trí
    public function print_form()
    {
        return $this->view('user.print_mass_form');
    }
    public function implodes()
    {
        $phpversion = floatval(mb_substr(phpversion(), 0, 3));
        if ($phpversion >= 7.4) {
        } else {
        }
        return false;
    }
    public function print_result($request)
    {
        $data = $request->all();
        $list_array_mssv = explode(',', $data['mssv']);
        $result = User::whereIn('user_code', $list_array_mssv)->get();
        return $this->view('user.print_mass_result', [
            'cards' => $result,
            'expire' => $data['date']
        ]);
    }
    //End Văn Trí

    // hiển thị trạng thái sinh viên các kỳ trước đó
    public function getListStatusStudent3Ben($request)
    {
        try {
            $list_status_student_3ben_before = ListStudent::where([['student_code', $request->student_code]])
                ->join('fz_terms', 'fz_list_student.term_id', 'fz_terms.id')
                ->join('curriculum', 'curriculum.id', 'fz_list_student.curriculum_id')
                ->orderBy('fz_terms.from_date', 'DESC')
                ->get(['fz_list_student.id', 'status', 'term_id', 'fz_terms.name']);

            return response()->json([
                'list_status_student_3ben_before' => $list_status_student_3ben_before,
            ]);
        } catch (\Throwable $th) {
            Log::error("-----------------------start err getListStatusStudent3Ben-------------------");
            Log::error($th->getFile() . " - " . $th->getLine() . " : " . $th->getMessage());
            Log::error("-----------------------end err getListStatusStudent3Ben-------------------");
            return response("", 500);
        }
    }


    public function loginToUser($id)
    {
        $user = User::find($id);

        Auth::loginUsingId($user->id);
        Lib::loadPermission(Auth::user());
        Lib::loadSession();

        return redirect()->route('admin.home');
    }


    public function importDataNewFromFile($file, $fullRow = false)
    {
        $data = Excel::toArray(new DisciplineImport(), $file);
        if (count($data[0]) <= 1) {
            return false;
        }

        if ($fullRow == false) {
            unset($data[0][0]);
        }

        return $data[0];
    }

    /**
     * lấy token đăng nhập
     *
     */
    public function getTokenLogin($request)
    {
        $userNeedLogin = User::where('user_level', 3)
            ->where(function ($q) use ($request) {
                return $q->where('user_code', $request->user_code)
                    ->orWhere('user_code', $request->user_login);
            })
            ->first();
        if (!$userNeedLogin) {
            return ResponseBuilder::Fail("Không tìm thấy sinh viên");
        }

        $now = Carbon::now();
        $arr = [
            'user_login' => $userNeedLogin->user_login,
            'user_login_as' => auth()->user()->user_login,
            'time' => (string)$now,
        ];

        $authenticator = new Authenticate2();
        $token = $authenticator->hash(json_encode($arr), 'e');
        return ResponseBuilder::Success($token);
    }

    /**
     * Import bulk user accounts from excel file
     *
     * @param Request $request
     * @return mixed
     */
    public function importUsers(Request $request)
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', '-1');
        // Validate cơ bản
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
            'user_level' => 'required|in:2,3,4'
        ], [
            'file.required' => 'Bạn cần chọn file để import',
            'file.mimes' => 'File không đúng định dạng (xlsx, xls, csv)',
            'user_level.required' => 'Bạn cần chọn loại tài khoản',
            'user_level.in' => 'Loại tài khoản không hợp lệ'
        ]);

        // Validate khóa nhập học chỉ cho sinh viên
        $userLevel = (int)$request->user_level;
        if ($userLevel === 3) {
            $request->validate([
                'grade_create' => 'required|exists:khoa_nhap_hoc,id'
            ], [
                'grade_create.required' => 'Bạn cần chọn khóa nhập học cho sinh viên',
                'grade_create.exists' => 'Khóa nhập học không tồn tại'
            ]);
        }

        DB::beginTransaction();
        try {
            $file = $request->file('file');

            // Xử lý khóa nhập học
            $gradeCreateValue = null;
            if ($userLevel === 3) {
                $inputGradeCreate = (int)$request->grade_create;
                $gradeCreate = KhoaNhapHoc::find($inputGradeCreate);
                if (!$gradeCreate) {
                    return ResponseBuilder::Fail("Không tìm thấy khóa nhập học.");
                }
                $gradeCreateValue = $gradeCreate->khoa;
            }
            $users = User::where('user_level', $userLevel)->get();
            $import = new UsersImport($users, $gradeCreateValue, $userLevel);
            Excel::import($import, $file);

            $errors = [];

            // Check standard validation failures
            if (count($import->failures()) > 0) {
                foreach ($import->failures() as $failure) {
                    $row = $failure->values();
                    if (!empty($row['_skip'])) {
                        continue;
                    }
                    $errors[] = 'Dòng ' . $failure->row() . ': ' . implode(', ', $failure->errors());
                }
            }

            // Check our custom errors (duplicates, etc)
            if (method_exists($import, 'getErrors') && count($import->getErrors()) > 0) {
                foreach ($import->getErrors() as $error) {
                    $errors[] = 'Dòng ' . ($error['row'] + 1) . ': ' . $error['message'];
                }
            }

            // If we have any errors, return with them
            if (count($errors) > 0) {
                DB::rollBack();
                return ResponseBuilder::Fail(implode("\n", $errors));
            }

            // Trigger StudentCreated events for automatic wallet creation
            $createdStudents = $import->getCreatedStudents();
            foreach ($createdStudents as $student) {
                event(new StudentCreated(
                    $student['user_code'],
                    $student['user_login'],
                    0 // initial balance = 0
                ));
            }

            DB::commit();

            $successMessage = 'Import tài khoản thành công';
            if (count($createdStudents) > 0) {
                $successMessage .= '. Đã tự động tạo ví cho ' . count($createdStudents) . ' sinh viên.';
            }

            return ResponseBuilder::Success($createdStudents, $successMessage);
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error($th);
            return ResponseBuilder::Fail('Đã xảy ra lỗi! Vui lòng liên hệ với cán bộ IT.');
        }
    }

    public function resetPassword(Request $request)
    {
        try {
            $user = User::where('id', $request->userId)->where('user_code', $request->userCode)->firstOrFail();
            $passwordReset = '123@123';
            $user->user_pass = HashFacade::make($passwordReset);
            $user->save();

            return ResponseBuilder::Success([], "Reset mật khẩu thành công!");
        } catch (\Throwable $th) {
            Log::error($th);
            return ResponseBuilder::Fail("Đã xảy ra lỗi! Vui lòng liên hệ với cán bộ IT.");
        }
    }

    public function changePassword(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'userId' => 'required|exists:user,id',
                'password' => 'required|string|min:6',
                'newPassword' => 'required|string|min:6',
                'confirmPassword' => 'required|string|min:6|same:newPassword',
            ], [
                'userId.required' => 'Không tìm thấy người dùng!',
                'userId.exists' => 'Không tìm thấy người dùng!',
                'password.required' => 'Mật khẩu không được bỏ trống!',
                'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự!',
                'newPassword.required' => 'Mật khẩu mới không được bỏ trống!',
                'newPassword.min' => 'Mật khẩu mới phải có ít nhất 6 ký tự!',
                'confirmPassword.required' => 'Xác nhận mật khẩu không được bỏ trống!',
                'confirmPassword.min' => 'Xác nhận mật khẩu phải có ít nhất 6 ký tự!',
                'confirmPassword.same' => 'Mật khẩu và xác nhận mật khẩu không khớp!',
            ]);

            if ($validator->fails()) {
                return ResponseBuilder::Fail($validator->errors()->first());
            }

            $user = User::find($request->userId);
            if (!HashFacade::check($request->password, $user->user_pass)) {
                return ResponseBuilder::Fail("Mật khẩu cũ không chính xác!");
            }
            $user->user_pass = HashFacade::make($request->newPassword);
            $user->save();

            return ResponseBuilder::Success([], "Đổi mật khẩu thành công!");
        } catch (\Throwable $th) {
            Log::error($th);
            return ResponseBuilder::Fail("Đã xảy ra lỗi!");
        }
    }


    // Download guardians template (.xlsx)
    public function downloadGuardianTemplate()
    {
        return Excel::download(new \App\Exports\GuardianTemplateExport(), 'guardian_import_template.xlsx');
    }

    // Import guardians accounts linked by student user_code
    public function importGuardians(Request $request)
    {
        $errors = [];
        $validator = Validator::make($request->all(), [
            'file' => 'required|mimes:xlsx,xls',
            'guardian_owner_type' => 'required|in:0,1,2,3',
        ], [
            'file.required' => 'File không được bỏ trống!',
            'file.mimes' => 'File không đúng định dạng (xlsx, xls)',
            'guardian_owner_type.required' => 'Loại người giám hộ không được bỏ trống!',
            'guardian_owner_type.in' => 'Loại người giám hộ không hợp lệ!',
        ]);
        if ($validator->fails()) {
            return ResponseBuilder::Fail($validator->errors()->first());
        }
        $file = $request->file('file');
        $ownerType = (int)$request->input('guardian_owner_type');
        $telcoNumber = TelecoNumber::get();

        try {
            $import = new GuardiansImport($ownerType, $telcoNumber);
            Excel::import($import, $file);
            $errors = $import->getErrors();
            $stats = $import->getStats();
            if (empty($errors)) {
                return ResponseBuilder::Success($stats, 'Import danh sách phụ huynh/giám hộ thành công.');
            }
            return ResponseBuilder::Fail($errors, $stats);
        } catch (\Throwable $th) {
            Log::error($th);
            return ResponseBuilder::Fail($th->getMessage(), [
                'processed_rows' => 0,
                'skipped_rows' => 0,
                'successful_rows' => 0,
                'error_count' => 0
            ]);
        }
    }
}



