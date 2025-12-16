<?php

namespace App\Imports;

use App\Models\PolicyObject;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Carbon\Carbon;
use Maatwebsite\Excel\Validators\Failure;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\RemembersRowNumber;

class PolicyObjectImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnError, SkipsOnFailure
{
    use Importable, SkipsErrors, SkipsFailures, RemembersRowNumber;

    private $results = [];
    private $successCount = 0;
    private $errorCount = 0;

    public function model(array $row)
    {
        try {
            $rowNumber = $this->getRowNumber();
            // Validate and prepare data
            $data = $this->prepareData($row);

            // Business rule: only allow if student exists in `user` table with user_level = 3
            $this->assertStudentExists($data);

            // Check if exact same record already exists to prevent duplicates
            $this->checkExactDuplicate($data);

            // Create new policy object
            $policyObject = PolicyObject::create($data);
            
            $this->successCount++;
            $this->results[] = [
                'status' => 'success',
                'row_data' => $row,
                'message' => 'Import thành công',
                'row_number' => $rowNumber,
                'data' => $data
            ];
            
            return $policyObject;
            
        } catch (\Exception $e) {
            $this->errorCount++;
            $this->results[] = [
                'status' => 'error',
                'row_data' => $row,
                'message' => $e->getMessage(),
                'row_number' => $rowNumber,
                'data' => $data ?? []
            ];
            return null;
        }
    }

    private function prepareData(array $row): array
    {
        return [
            'student_code' => trim($row['ma_sinh_vien'] ?? ''),
            'policy_type' => trim($row['loai_chinh_sach'] ?? ''),
            'policy_description' => trim($row['mo_ta_chinh_sach'] ?? ''),
            'support_percentage' => !empty($row['ty_le_ho_tro']) ? (float)$row['ty_le_ho_tro'] : null,
            'support_amount' => !empty($row['so_tien_ho_tro']) ? (float)$row['so_tien_ho_tro'] : null,
            'support_frequency' => trim($row['tan_suat_ho_tro'] ?? ''),
            'eligibility_criteria' => trim($row['dieu_kien_du_tieu_chuan'] ?? ''),
            'min_gpa' => !empty($row['diem_gpa_toi_thieu']) ? (float)$row['diem_gpa_toi_thieu'] : null,
            'family_situation' => trim($row['hoan_canh_gia_dinh'] ?? ''),
            'family_income' => !empty($row['thu_nhap_gia_dinh']) ? (float)$row['thu_nhap_gia_dinh'] : null,
            'document_number' => trim($row['so_giay_to'] ?? ''),
            'document_date' => $this->parseDate($row['ngay_cap_giay_to'] ?? ''),
            'document_place' => trim($row['noi_cap_giay_to'] ?? ''),
            'valid_from' => $this->parseDate($row['hieu_luc_tu_ngay'] ?? ''),
            'valid_to' => $this->parseDate($row['hieu_luc_den_ngay'] ?? ''),
            'note' => trim($row['ghi_chu'] ?? ''),
            'created_by' => (auth()->user()->name ?? auth()->user()->user_login ?? 'System')
        ];
    }

    private function parseDate($dateString)
    {
        if (empty($dateString)) {
            return null;
        }

        try {
            // Try different date formats
            $formats = ['Y-m-d', 'd/m/Y', 'd-m-Y', 'Y/m/d'];
            
            foreach ($formats as $format) {
                $date = \DateTime::createFromFormat($format, $dateString);
                if ($date !== false) {
                    return $date->format('Y-m-d');
                }
            }
            
            // Try Carbon parse
            return Carbon::parse($dateString)->format('Y-m-d');
        } catch (\Exception $e) {
            throw new \Exception("Định dạng ngày không hợp lệ: {$dateString}");
        }
    }

    private function assertStudentExists(array $data): void
    {
        $code = $data['student_code'] ?? '';
        if ($code === '') {
            throw new \Exception('Mã sinh viên không được để trống');
        }

        $exists = DB::table('user')
            ->where('user_code', $code)
            ->where('user_level', 3)
            ->exists();

        if (!$exists) {
            throw new \Exception("Mã sinh viên '{$code}' không tồn tại hoặc không phải sinh viên (user_level=3)");
        }
    }

    private function checkExactDuplicate(array $data): void
    {
        // Check if exact same record exists (all key fields match)
        $existing = PolicyObject::where('student_code', $data['student_code'])
            ->where('policy_type', $data['policy_type'])
            ->where(function($q) use ($data) {
                $q->where('valid_from', '<=', $data['valid_to'])
                  ->where('valid_to', '>=', $data['valid_from']);
            })
            ->exists();

        if ($existing) {
            throw new \Exception("Bản ghi đã tồn tại: Sinh viên '{$data['student_code']}' - '{$data['policy_type']}'");
        }
    }

    public function rules(): array
    {
        return [
            'ma_sinh_vien' => 'required|string|max:50',
            'loai_chinh_sach' => 'required|string|max:100',
            'ty_le_ho_tro' => 'nullable|numeric|min:0|max:100',
            'so_tien_ho_tro' => 'nullable|numeric|min:0',
            'diem_gpa_toi_thieu' => 'nullable|numeric|min:0|max:4',
            'thu_nhap_gia_dinh' => 'nullable|numeric|min:0',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'ma_sinh_vien.required' => 'Mã sinh viên là bắt buộc',
            'loai_chinh_sach.required' => 'Loại chính sách là bắt buộc',
            'ty_le_ho_tro.numeric' => 'Tỷ lệ hỗ trợ phải là số',
            'ty_le_ho_tro.max' => 'Tỷ lệ hỗ trợ không được vượt quá 100%',
            'so_tien_ho_tro.numeric' => 'Số tiền hỗ trợ phải là số',
            'diem_gpa_toi_thieu.numeric' => 'Điểm GPA phải là số',
            'diem_gpa_toi_thieu.max' => 'Điểm GPA không được vượt quá 4.0',
            'thu_nhap_gia_dinh.numeric' => 'Thu nhập gia đình phải là số',
        ];
    }

    public function getResults(): array
    {
        return $this->results;
    }

    public function getSuccessCount(): int
    {
        return $this->successCount;
    }

    public function getErrorCount(): int
    {
        return $this->errorCount;
    }

    public function getErrors(): array
    {
        return array_filter($this->results, fn($result) => $result['status'] === 'error');
    }

    public function onFailure(Failure ...$failures)
    {
        foreach ($failures as $f) {
            $this->errorCount++;
            $this->results[] = [
                'status' => 'error',
                'row_data' => $f->values(),
                'message' => implode(', ', $f->errors()),
            ];
        }
    }
}
