<?php

namespace App\Imports;

use App\Models\Fu\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class UsersImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure, SkipsEmptyRows
{
    use SkipsFailures;

    private $errors = [];
    private $rowNumber = 0;
    private $createdStudents = []; // Track created students for wallet creation
    private $users = null;
    private $gradeCreate = null;
    private $userLevel = 3; // Default user level

    public function __construct($users = null, $gradeCreate = null, $userLevel = 3)
    {
        $this->users = $users;
        $this->gradeCreate = $gradeCreate;
        $this->userLevel = $userLevel;
    }

    private function getVal(array $row, array $keys, $default = '')
    {
        foreach ($keys as $k) {
            if (array_key_exists($k, $row) && $row[$k] !== null && $row[$k] !== '') {
                return $row[$k];
            }
        }
        return $default;
    }

    public function onError(array $row, string $field, string $message)
    {
        $this->errors[] = [
            'row' => $this->rowNumber,
            'field' => $field,
            'message' => $message,
            'row_data' => $row,
        ];
    }

    public function getErrors()
    {
        return $this->errors;
    }

    /**
     * Get list of created students for wallet creation
     */
    public function getCreatedStudents()
    {
        return $this->createdStudents;
    }

    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        if (!empty($row['_skip'])) {
            return null; // skip row an toàn
        }
        $this->rowNumber++;

        // Xác định mã tài khoản theo loại người dùng
        $userCode = $row['ma_sinh_vien'] ?? $row['ma_can_bo_giang_vien'] ?? '';

        // Kiểm tra nếu người dùng đã tồn tại với user_login hoặc user_code hoặc email hoặc số điện thoại
        $existingCodeUser = $this->users->where('user_code', $userCode)->first();
        $existingEmailUser = $this->users->where('user_email', $row['email'])->first();
        $existingPhoneUser = $this->users->where('user_telephone', $row['so_dien_thoai'])->first();

        if ($existingCodeUser) {
            $this->onError($row, $this->userLevel == 3 ? 'ma_sinh_vien' : 'ma_can_bo_giang_vien', "Mã tài khoản '{$userCode}' đã tồn tại trong hệ thống.");
            return null;
        }

        if ($existingEmailUser) {
            $this->onError($row, "email", "Email '{$row['email']}' đã tồn tại trong hệ thống.");
            return null;
        }

        if ($existingPhoneUser) {
            $this->onError($row, "so_dien_thoai", "Số điện thoại '{$row['so_dien_thoai']}' đã tồn tại trong hệ thống.");
            return null;
        }

        $dob = null;
        if (!empty($row['ngay_sinh'])) {
            $dobValue = trim($row['ngay_sinh']);

            // Kiểm tra định dạng ngày sinh strict
            $validFormats = [
                'd-m-Y',    // 02-04-2009
                'd/m/Y',    // 02/04/2009
                'Y-m-d',    // 2009-04-02
                'd-m-y',    // 02-04-09
                'd/m/y',    // 02/04/09
            ];

            $isValidFormat = false;
            $parsedDate = null;

            foreach ($validFormats as $format) {
                $date = \DateTime::createFromFormat($format, $dobValue);
                if ($date && $date->format($format) === $dobValue) {
                    $parsedDate = $date;
                    $isValidFormat = true;
                    break;
                }
            }

            if (!$isValidFormat) {
                $this->onError($row, "ngay_sinh", "Ngày sinh '{$dobValue}' không đúng định dạng. Vui lòng chuyển định dạng cột ngày sinh sang 'text' và nhập lại.");
                return null;
            }

            try {
                $dob = $parsedDate->format('Y-m-d');
                // $dobCarbon = Carbon::createFromFormat('Y-m-d', $dob);

                // // Kiểm tra ngày sinh không được trong tương lai
                // if ($dobCarbon->isFuture()) {
                //     $this->onError($row, "ngay_sinh", "Ngày sinh '{$dobValue}' không thể là ngày trong tương lai.");
                //     return null;
                // }

                // // Kiểm tra ngày sinh hợp lý (không quá 120 tuổi)
                // if ($dobCarbon->diffInYears(Carbon::now()) > 120) {
                //     $this->onError($row, "ngay_sinh", "Ngày sinh '{$dobValue}' không hợp lý (quá 120 tuổi).");
                //     return null;
                // }

            } catch (\Exception $e) {
                $this->onError($row, "ngay_sinh", "Ngày sinh '{$dobValue}' không hợp lệ.");
                return null;
            }
        }


        // Xử lý gender (gioi_tinh)
        $gender = trim($row['gioi_tinh']) ?? 1; // Mặc định là Nam
        // Sử dụng user_level từ form thay vì từ file Excel
        $userLevel = $this->userLevel;

        // Xử lý các trường địa chỉ mới
        $specificAddress = trim($row['dia_chi_lien_he'] ?? '');
        $province = trim($row['tinh_thanh_pho'] ?? '');
        $district = trim($row['quan_huyen'] ?? '');
        $ward = trim($row['xa_phuong'] ?? '');

        // Gộp quận/huyện và xã/phường thành commune_update
        $communeUpdate = '';
        if (!empty($district) && !empty($ward)) {
            $communeUpdate = $district . ', ' . $ward;
        } elseif (!empty($district)) {
            $communeUpdate = $district;
        } elseif (!empty($ward)) {
            $communeUpdate = $ward;
        }

        // Map các tên cột: chấp nhận cả tiếng Anh cũ và tiếng Việt không dấu có gạch dưới
        $birthPlace      = $this->getVal($row, ['birth_place', 'noi_sinh'], '');
        $religionVal     = $this->getVal($row, ['religion', 'ton_giao'], '');
        $admissionTime   = $this->getVal($row, ['admission_time', 'thoi_gian_tuyen_sinh'], '');
        $educationLevel  = $this->getVal($row, ['education_level', 'trinh_do_van_hoa'], '');
        $admissionMethod = $this->getVal($row, ['admission_method', 'hinh_thuc_tuyen_sinh'], '');
        $trainingType    = $this->getVal($row, ['training_type', 'loai_hinh_dao_tao'], '');
        $trainingMethod  = $this->getVal($row, ['training_method', 'hinh_thuc_dao_tao'], '');
        $admissionTarget = $this->getVal($row, ['admission_target', 'doi_tuong_tuyen_sinh'], '');

        // Tự động tạo user_address từ các trường địa chỉ chi tiết
        $addressParts = [];
        if (!empty($specificAddress)) {
            $addressParts[] = $specificAddress;
        }
        if (!empty($province)) {
            $addressParts[] = $province;
        }
        if (!empty($communeUpdate)) {
            $addressParts[] = $communeUpdate;
        }

        $fullAddress = implode(', ', $addressParts);

        // Nếu không có địa chỉ chi tiết, sử dụng địa chỉ cũ (nếu có)
        if (empty($fullAddress) && !empty($row['dia_chi'])) {
            $fullAddress = trim($row['dia_chi']);
        }

        // Track students (user_level = 3) for automatic wallet creation
        if ($userLevel == 3) {
            $this->createdStudents[] = [
                'user_code' => $row['ma_sinh_vien'],
                'user_login' => $row['ma_sinh_vien'],
                'user_level' => $userLevel
            ];
        }

        // Xử lý mã tài khoản tùy theo loại user
        $userCode = $row['ma_sinh_vien'] ?? $row['ma_can_bo_giang_vien'] ?? '';

        $data = [
            'user_login'      => $userCode,
            'user_pass'       => Hash::make('123@123'),
            'user_email'      => $row['email'],
            'user_code'       => $userCode,
            'old_user_code'  => $row['ma_sinh_vien_cu'] ?? '',
            'user_surname'    => $row['ho'] ?? '',
            'user_middlename' => $row['ten_dem'] ?? '',
            'user_givenname'  => $row['ten'] ?? '',
            'user_DOB'        => $dob,
            'user_telephone'  => $row['so_dien_thoai'] ?? '',
            'gender'          => $gender,
            'study_status'    => 0,
            'study_status_code' => '',
            'grade_create'    => $userLevel == 3 ? $this->gradeCreate : '',
            'user_level'      => $userLevel,
            'created_at'      => Carbon::now(),
            'updated_at'      => Carbon::now(),
        ];

        // Gán các cột tùy chọn nếu có trong DB
        $optionalCols = [
            'user_address' => $fullAddress,
            'specific_address_update' => $specificAddress,
            'province_update' => $province,
            'commune_update'  => $communeUpdate,
            'dantoc'          => $row['dan_toc'] ?? 'Kinh',
            'quoctich'        => $row['quoc_tich'] ?? 'Viet Nam',
            'cmt'             => $row['cmt'] ?? '',
            'noicap'          => $row['noi_cap'] ?? '',
            'birth_place'     => $birthPlace,
            'religion'        => $religionVal,
            'admission_time'  => $userLevel == 3 ? $admissionTime : '',
            'education_level' => $userLevel == 3 ? $educationLevel : '',
            'admission_method' => $userLevel == 3 ? $admissionMethod : '',
            'training_type'   => $userLevel == 3 ? $trainingType : '',
            'training_method' => $userLevel == 3 ? $trainingMethod : '',
            'admission_target' => $userLevel == 3 ? $admissionTarget : '',
            'course'          => $userLevel == 3 ? ($this->gradeCreate ?? '') : '',
        ];
        foreach ($optionalCols as $col => $val) {
            if (Schema::hasColumn('user', $col)) {
                $data[$col] = $val;
            }
        }

        return new User($data);
    }

    /**
     * @return array
     */
    public function rules(): array
    {
        $rules = [
            'ma_sinh_vien' => 'nullable|regex:/^[a-zA-Z0-9_]+$/',
            'ma_can_bo_giang_vien' => 'nullable|regex:/^[a-zA-Z0-9_]+$/',
            'email'     => 'required|email',
            'ho'        => 'required',
            'ten_dem'   => 'required',
            'ten'       => 'required',
            'ngay_sinh' => 'required',
            'so_dien_thoai' => 'required',
            'gioi_tinh' => 'required|in:0,1',
            'dan_toc'   => 'required',
            // Các trường tùy chọn
            'birth_place' => 'nullable|string|max:255',
            'cmt' => 'nullable|string|max:50',
            'quoc_tich' => 'nullable|string|max:100',
            'religion' => 'nullable|string|max:100',
            'dia_chi_lien_he' => 'nullable|string|max:500',
            'tinh_thanh_pho' => 'nullable|string|max:100',
            'quan_huyen' => 'nullable|string|max:100',
            'xa_phuong' => 'nullable|string|max:100',
        ];

        // Chỉ validate các trường tuyển sinh cho sinh viên (user_level = 3)
        if ($this->userLevel == 3) {
            $rules = array_merge($rules, [
                'admission_time' => 'nullable|string|max:255',
                'education_level' => 'nullable|string|max:255',
                'admission_method' => 'nullable|string|max:255',
                'training_type' => 'nullable|string|max:255',
                'training_method' => 'nullable|string|max:255',
                'admission_target' => 'nullable|string|max:255',
                'major' => 'nullable|string|max:255',
                'course' => 'nullable|string|max:255',
            ]);
        }

        return $rules;
    }

    public function prepareForValidation($data, $index)
    {
        // Nếu cả dòng đều trống thì bỏ qua luôn
        if (empty(array_filter($data))) {
            $data['_skip'] = true;
        }
    
        // Nếu không có mã SV và cũng không có mã CBGV thì bỏ qua
        if (empty($data['ma_sinh_vien']) && empty($data['ma_can_bo_giang_vien'])) {
            $data['_skip'] = true;
        }
    
        return $data;
    }

    /**
     * Custom validation messages
     */
    public function customValidationMessages()
    {
        return [
            'ma_sinh_vien.required' => 'Mã sinh viên là bắt buộc.',
            'ma_sinh_vien.regex' => 'Mã sinh viên chỉ được chứa chữ cái, số và dấu gạch dưới.',
            'email.required' => 'Email là bắt buộc.',
            'email.email' => 'Email không đúng định dạng.',
            'ho.required' => 'Họ là bắt buộc.',
            'ten_dem.required' => 'Tên đệm là bắt buộc.',
            'ten.required' => 'Tên là bắt buộc.',
            'ngay_sinh.required' => 'Ngày sinh là bắt buộc.',
            'so_dien_thoai.required' => 'Số điện thoại là bắt buộc.',
            'quyen_truy_cap.required' => 'Quyền truy cập là bắt buộc.',
            'quyen_truy_cap.in' => 'Quyền truy cập phải là  2, 3 hoặc 4.',
            'gioi_tinh.required' => 'Giới tính là bắt buộc.',
            'gioi_tinh.in' => 'Giới tính phải là 0 (Nữ) hoặc 1 (Nam).',
            'dan_toc.required' => 'Dân tộc là bắt buộc.',
            // 'khoa_nhap_hoc.required' => 'Khóa nhập học là bắt buộc.',
        ];
    }
}
