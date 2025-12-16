<?php

namespace App\Imports;

use App\Models\Sms\Account;
use App\Models\Fu\User as FuUser;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class GuardiansImport implements ToModel, WithHeadingRow, SkipsOnFailure
{
    use SkipsFailures;

    public $errors = [];
    private $ownerType;
    private $telcoNumber;
    private $processedRows = 0;
    private $skippedRows = 0;

    // Valid owner types for guardians/parents
    private const VALID_OWNER_TYPES = [1, 2, 3];
    private const VALID_OWNER_TYPES_NAME = [1=> 'Cha', 2=> 'Mẹ', 3=> 'Người giám hộ khác'];

    
    // Valid telco providers
    private const VALID_TELCOS = ['mobi', 'vina', 'htc', 'sfone', 'viettel', 'evn', 'beeline', 'wintel'];

    public function __construct(int $ownerType, $telcoNumber)
    {
        $this->ownerType = $ownerType;
        $this->telcoNumber = $telcoNumber;
        // Validate owner type on construction
        if (!in_array($ownerType, self::VALID_OWNER_TYPES)) {
            throw new \InvalidArgumentException("Invalid owner type: {$ownerType}. Must be one of: " . implode(', ', self::VALID_OWNER_TYPES));
        }
    }

    public function model(array $row)
    {
        try {
            $this->processedRows++;
            
            // Find student by user_code or user_login (must be level 3)
            $student = $this->findStudent($row);
            if (!$student) {
                $this->addError($row, "Không tìm thấy sinh viên với mã hoặc tên truy cập");
                return null;
            }

            // Validate required fields for guardian/parent
            $validationErrors = $this->validateGuardianData($row);
            if (!empty($validationErrors)) {
                $this->addError($row, 'Lỗi dữ liệu: ' . implode('; ', $validationErrors), $student->user_code);
                return null;
            }

            // Create or update account
            $account = $this->createOrUpdateAccount($row, $student);
            return $account;
        } catch (\Throwable $th) {
            Log::error('GuardiansImport error', [
                'error' => $th->getMessage(),
                'trace' => $th->getTraceAsString(),
                'row_data' => $row
            ]);
            
            $studentCode = $student->user_code ?? 'unknown';
            $this->addError($row, 'Lỗi hệ thống: ' . $th->getMessage(), $studentCode);
            return null;
        }
    }

    /**
     * Find student by user_code or user_login
     */
    private function findStudent(array $row): ?FuUser
    {
        $studentCode = trim($row['ma_sinh_vien'] ?? '');
        $studentLogin = trim($row['ten_truy_cap'] ?? '');
        
        if (empty($studentCode) && empty($studentLogin)) {
            return null;
        }
        
        // Try to find by user_code first
        if (!empty($studentCode)) {
            $student = FuUser::where('user_code', $studentCode)
                ->where('user_level', 3)
                ->first();
            if ($student) {
                return $student;
            }
        }
        
        // Fallback to user_login
        if (!empty($studentLogin)) {
            return FuUser::where('user_login', $studentLogin)
                ->where('user_level', 3)
                ->first();
        }
        
        return null;
    }

    /**
     * Validate guardian data
     */
    private function validateGuardianData(array $row): array
    {
        $errors = [];

        if (empty(trim($row['ma_sinh_vien'] ?? ''))) {
            $errors[] = 'Mã sinh viên là bắt buộc';
            return $errors;
        }
        
        // Check if owner type is valid
        if (!in_array($this->ownerType, self::VALID_OWNER_TYPES)) {
            $errors[] = 'Mối quan hệ với sinh viên không hợp lệ';
            return $errors;
        }
        
        // Required field validation
        if (empty(trim($row['ho_ten'] ?? ''))) {
            $errors[] = 'Họ tên là bắt buộc';
        }
        
        $phone = trim($row['so_dien_thoai'] ?? '');
        if (empty($phone)) {
            $errors[] = 'Số điện thoại là bắt buộc';
        } else {
            // Validate phone format (basic validation)
            if (!$this->isValidPhoneNumber($phone)) {
                $errors[] = 'Số điện thoại không hợp lệ';
            } 
        }
        
        if (empty(trim($row['cmnd_cccd_ho_chieu'] ?? ''))) {
            $errors[] = 'CMND/CCCD/Hộ chiếu là bắt buộc';
        }
        
        if (empty(trim($row['ngay_cap'] ?? ''))) {
            $errors[] = 'Ngày cấp là bắt buộc';
        }
        
        if (empty(trim($row['noi_cap'] ?? ''))) {
            $errors[] = 'Nơi cấp là bắt buộc';
        }
        
        return $errors;
    }

    /**
     * Basic phone number validation
     */
    private function isValidPhoneNumber(string $phone): bool
    {
        // Remove spaces and special characters except +
        $cleanPhone = preg_replace('/[^\d+]/', '', $phone);
        
        // Check if it's a valid Vietnamese phone number pattern
        // Vietnamese mobile: starts with 03, 05, 07, 08, 09 and has 10-11 digits
        // Or international format starting with +84
        return preg_match('/^(\+84|84|0)(3|5|7|8|9)\d{8}$/', $cleanPhone) === 1;
    }

    /**
     * Check for duplicate phone number within same student
     */
    private function isDuplicatePhone(string $phone): bool
    {
        $query = Account::where('phone', $phone);
        return $query->exists();
    }

    /**
     * Create or update account
     */
    private function createOrUpdateAccount(array $row, FuUser $student)
    {
        DB::transaction(function () use ($student, $row) {
            // Đánh dấu tất cả account cũ là inactive
            Account::where('student_login', $student->user_login)
                ->where('owner_type', $this->ownerType)
                ->update(['is_active' => 0]);
        
            // Thêm hoặc cập nhật 1 record duy nhất
            $account = Account::updateOrCreate(
                [
                    'student_login' => $student->user_login,
                    'owner_type'    => $this->ownerType,
                    'phone' => trim($row['so_dien_thoai'] ?? ''),
                ],
                [
                    'student_code' => $student->user_code,
                    'student_name' => $student->fullname(),
                    'owner_name' => trim($row['ho_ten'] ?? ''),
                    'owner_id_number' => trim($row['cmnd_cccd_ho_chieu'] ?? ''),
                    'owner_id_issue_date' => $this->parseDate($row['ngay_cap'] ?? null),
                    'owner_id_issue_place' => trim($row['noi_cap'] ?? ''),
                    'relationship' => self::VALID_OWNER_TYPES_NAME[$this->ownerType],
                    'telco' => $this->getTelcoNumber($row['so_dien_thoai'] ?? ''),
                    'is_active' => 1,
                    'created_on' => Carbon::now(),
                ]
            );
        
            return $account;
        });
    }

    /**
     * Parse date from various formats
     */
    private function parseDate(?string $dateString): ?string
    {
        if (empty($dateString)) {
            return null;
        }
        
        try {
            // Handle different date formats
            $dateString = str_replace('/', '-', trim($dateString));
            
            // Try to parse with Carbon for better date handling
            $parsedDate = Carbon::createFromFormat('d-m-Y', $dateString) 
                ?? Carbon::createFromFormat('Y-m-d', $dateString)
                ?? Carbon::parse($dateString);
            
            return $parsedDate->format('Y-m-d');
        } catch (\Exception $e) {
            Log::warning("Failed to parse date: {$dateString}", ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Add error with context
     */
    private function addError(array $row, string $message, string $studentCode = null): void
    {
        $studentCode = $studentCode ?? ($row['ma_sinh_vien'] ?? 'unknown');
        $this->errors[] = "Dòng {$this->processedRows} (Mã SV: {$studentCode}): {$message}";
        $this->skippedRows++;
    }

    /**
     * Get all errors
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * Get import statistics
     */
    public function getStats(): array
    {
        return [
            'processed_rows' => $this->processedRows ?? 0,
            'skipped_rows' => $this->skippedRows ?? 0,
            'successful_rows' => $this->processedRows - $this->skippedRows ?? 0,
            'error_count' => count($this->errors) ?? 0
        ];
    }

    /**
     * Reset stats for reuse
     */
    public function resetStats(): void
    {
        $this->errors = [];
        $this->processedRows = 0;
        $this->skippedRows = 0;
    }

    public function getTelcoNumber($phone): string
    {
        $telcoNumber = $this->telcoNumber;
        foreach ($telcoNumber as $key => $value) {
            if (str_starts_with($phone, $value['number'])) {
                return $value['code'];
            }
        }
        return '';
    }
}