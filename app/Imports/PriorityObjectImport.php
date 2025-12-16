<?php

namespace App\Imports;

use App\Models\PriorityObject;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Carbon\Carbon;
use Maatwebsite\Excel\Validators\Failure;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Maatwebsite\Excel\Concerns\RemembersRowNumber;

class PriorityObjectImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnError, SkipsOnFailure, WithChunkReading, WithBatchInserts
{
    use Importable, SkipsErrors, SkipsFailures, RemembersRowNumber;

    private $results = [];
    private $successCount = 0;
    private $errorCount = 0;
    private $createdBy;
    private $chunkSize = 1000;
    private $batchSize = 1000;

    /**
     * @param string|null $createdBy  user_login của người import (nên truyền vào từ controller)
     * @param array $options optionally: chunkSize, batchSize
     */
    public function __construct($createdBy = null, array $options = [])
    {
        $this->createdBy = $createdBy ?? (auth()->user()->user_login ?? 'System');
        $this->chunkSize = $options['chunkSize'] ?? $this->chunkSize;
        $this->batchSize = $options['batchSize'] ?? $this->batchSize;
    }

    /**
     * Convert a row to a model. Each row is handled inside a transaction (with retry) to reduce deadlock issues.
     */
    public function model(array $row)
    {
        try {
            // Get row number
            $rowNumber = $this->getRowNumber();

            $data = $this->prepareData($row);

            // Business rule: student must exist
            $this->assertStudentExists($data);

            // Use DB transaction with retry attempts to reduce chance of deadlock
            $created = DB::transaction(function () use ($data, $row) {
                // Best-effort duplicate check in application layer
                $this->checkExactDuplicate($data);

                return PriorityObject::create($data);
            }, 5);

            $this->successCount++;
            $this->results[] = [
                'status' => 'success',
                'row_data' => $row,
                'message' => 'Import thành công',
                'row_number' => $rowNumber,
                'data' => $data
            ];

            return $created;
        } catch (QueryException $qe) {
            $this->errorCount++;
            $message = $qe->getMessage();
            Log::warning('PriorityObject import - query exception', ['row' => $row, 'error' => $message]);
            $this->results[] = [
                'status' => 'error',
                'row_data' => $row,
                'message' => 'DB error: ' . $message,
                'row_number' => $rowNumber,
                'data' => $data ?? []
            ];

            return null;
        } catch (\Exception $e) {
            $this->errorCount++;
            Log::warning('PriorityObject import - exception', ['row' => $row, 'error' => $e->getMessage()]);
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

    /**
     * Prepare and normalise data from excel row
     */
    private function prepareData(array $row): array
    {
        $docDate = $this->parseDate($row['ngay_cap_giay_to'] ?? null);
        $validFrom = $this->parseDate($row['hieu_luc_tu_ngay'] ?? null);
        $validTo = $this->parseDate($row['hieu_luc_den_ngay'] ?? null);

        return [
            'student_code' => trim($row['ma_sinh_vien'] ?? ''),
            'priority_type' => trim($row['loai_doi_tuong_uu_tien'] ?? ''),
            'priority_description' => trim($row['mo_ta_chi_tiet'] ?? ''),
            'priority_percentage' => '' !== trim((string)($row['ty_le_uu_tien'] ?? '')) ? (float)$row['ty_le_uu_tien'] : null,
            'priority_amount' => '' !== trim((string)($row['so_tien_uu_tien'] ?? '')) ? (float)$row['so_tien_uu_tien'] : null,
            'document_number' => trim($row['so_giay_to'] ?? ''),
            'document_date' => $docDate,
            'document_place' => trim($row['noi_cap_giay_to'] ?? ''),
            'valid_from' => $validFrom,
            'valid_to' => $validTo,
            'note' => trim($row['ghi_chu'] ?? ''),
            'created_by' => $this->createdBy,
        ];
    }

    /**
     * Parse various date formats and Excel serial date numbers.
     * Returns Y-m-d string or null if cannot parse.
     */
    private function parseDate($dateString)
    {
        if ($dateString === null || $dateString === '') {
            return null;
        }

        // Handle Excel serialized dates (numbers)
        if (is_numeric($dateString)) {
            try {
                $dt = ExcelDate::excelToDateTimeObject((float)$dateString);
                return Carbon::instance($dt)->format('Y-m-d');
            } catch (\Exception $e) {
                // continue to try string formats
            }
        }

        $formats = ['Y-m-d', 'd/m/Y', 'd-m-Y', 'Y/m/d', 'd.m.Y', 'm/d/Y'];

        foreach ($formats as $format) {
            $d = \DateTime::createFromFormat($format, (string)$dateString);
            if ($d !== false) {
                return $d->format('Y-m-d');
            }
        }

        // Last resort: Carbon parse — if fails, log and return null (don't throw to avoid stopping import)
        try {
            $date = Carbon::parse($dateString);
            return $date->format('Y-m-d');
        } catch (\Exception $e) {
            Log::warning('PriorityObject import - invalid date format', ['value' => $dateString]);
            return null;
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

    /**
     * App-level duplicate check (best-effort).
     * Recommend also adding a DB unique index to avoid race conditions.
     */
    private function checkExactDuplicate(array $data): void
    {
        $query = PriorityObject::where('student_code', $data['student_code'])
            ->where('priority_type', $data['priority_type']);

        // If there's a document number, treat it as a strong uniqueness key
        if (!empty($data['document_number'])) {
            $query->where('document_number', $data['document_number']);
        } else {
            // Otherwise try to match on valid_from/valid_to if available
            if (!empty($data['valid_from'])) {
                $query->where('valid_from', '<=', $data['valid_to']);
            }
            if (!empty($data['valid_to'])) {
                $query->where('valid_to', '>=', $data['valid_from']);
            }

            // As a fallback, match by description + amount (reduces accidental duplicates)
            if (empty($data['document_number']) && empty($data['valid_from']) && empty($data['valid_to'])) {
                $query->where('priority_description', $data['priority_description'] ?? '');
                if ($data['priority_amount'] !== null) {
                    $query->where('priority_amount', $data['priority_amount']);
                }
            }
        }

        $existing = $query->exists();

        if ($existing) {
            throw new \Exception("Bản ghi có thể trùng lặp: sinh viên '{$data['student_code']}', loại '{$data['priority_type']}'");
        }
    }

    /** Validation rules used by Maatwebsite
     * Note: date parsing is handled more flexibly in parseDate()
     */
    public function rules(): array
    {
        return [
            'ma_sinh_vien' => 'required|max:50',
            'loai_doi_tuong_uu_tien' => 'required|string|max:100',
            'ty_le_uu_tien' => 'nullable|numeric|min:0|max:100',
            'so_tien_uu_tien' => 'nullable|numeric|min:0',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'ma_sinh_vien.required' => 'Mã sinh viên là bắt buộc',
            'loai_doi_tuong_uu_tien.required' => 'Loại đối tượng ưu tiên là bắt buộc',
            'ty_le_uu_tien.numeric' => 'Tỷ lệ ưu tiên phải là số',
            'ty_le_uu_tien.max' => 'Tỷ lệ ưu tiên không được vượt quá 100%',
            'so_tien_uu_tien.numeric' => 'Số tiền ưu tiên phải là số',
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

    // Chunking & batch insert sizes
    public function chunkSize(): int
    {
        return $this->chunkSize;
    }

    public function batchSize(): int
    {
        return $this->batchSize;
    }
}
