<?php

namespace App\Imports;

use App\Models\Dra\CurriCulum;
use App\Models\Fee\FeeSubject;
use App\Models\Fu\Subject;
use App\Models\Fu\Term;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class FeeSubjectImport implements ToCollection, WithHeadingRow
{
    public $importErrors = '';
    public $success = 0;
    public $fail = 0;
    
    public function getErrors() {
        return $this->importErrors;
    }

    public function getSuccess() {
        return $this->success;
    }

    public function getFail() {
        return $this->fail;
    }


    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // DB::beginTransaction();
            $subject_code = trim($row['ma_mon']);
            $tuition_fee = (int)$row['hoc_phi'];
            $relearn_fee = (int)$row['phi_hoc_lai'];
            $retest_fee = (int)$row['phi_thi_lai'];
            $curriculum_id = (int)$row['id_khung'];
            $detail = $row['dien_giai'];
            $current_time = Carbon::now();
            $staff_login = Auth::user()->user_login;
            try {
                $subject = Subject::where('subject_code', $subject_code)->first();
                if (!$subject) {
                    $this->importErrors .= "Mã môn $subject_code không tồn tại. \n";
                    $this->fail++;
                    continue;
                }
                $curriculum = CurriCulum::where('id', $curriculum_id)->first();
                if (!$curriculum) {
                    $this->importErrors .= "Khung đào tạo $curriculum_id không tồn tại. \n";
                    $this->fail++;
                    continue;
                }

                $last_term = Term::orderBy('id', 'desc')->first();

                FeeSubject::where('subject_id', $subject->id)
                ->where('curriculum_id', $curriculum_id)
                ->update([
                    'status' => 0
                ]);

                $result = FeeSubject::create([
                    'subject_id' => $subject->id,
                    'subject_code' => $subject_code,
                    'subject_name' => $subject->subject_name,
                    'tuition_fee' => $tuition_fee,
                    'relearn_fee' => $relearn_fee,
                    'retest_fee' => $retest_fee,
                    'curriculum_id' => $curriculum_id,
                    'detail' => $detail,
                    'term_id' => $last_term->id,
                    'created_at' => $current_time,
                    'updated_at' => $current_time,
                    'created_by' => $staff_login,
                    'status' => 1
                ]);

                if (!$result) {
                    $this->importErrors .= "Lỗi khi tạo phí môn học $subject_code khung $curriculum_id. \n";
                    $this->fail++;
                    continue;
                }

                // DB::commit();
                $this->success++;
            } catch (\Exception $e) {
                $this->fail++;
                $this->importErrors .= $e->getMessage() . "\n";
                Log::error($e);
                // DB::rollBack();
                continue;
            }
        }
    }

    /**
     * @return array
     */
    public function rules(): array
    {
        return [
            'ma_mon' => 'required|regex:/^[a-zA-Z0-9_]+$/',
            'tuition_fee' => 'required|numeric|min:0',
            'relearn_fee' => 'required|numeric|min:0',
            'retest_fee' => 'required|numeric|min:0',
            'id_khung' => 'required|numeric',
        ];
    }

    /**
     * @return array
     */
    public function customValidationMessages()
    {
        return [
            'ma_mon.required' => 'Mã môn không được bỏ trống',
            'tuition_fee.required' => 'Học phí không được bỏ trống',
            'tuition_fee.numeric' => 'Học phí phải là số',
            'tuition_fee.min' => 'Học phí phải lớn hơn 0',
            'relearn_fee.required' => 'Học phí không được bỏ trống',
            'relearn_fee.numeric' => 'Học phí phải là số',
            'relearn_fee.min' => 'Học phí phải lớn hơn 0',
            'retest_fee.required' => 'Học phí không được bỏ trống',
            'retest_fee.numeric' => 'Học phí phải là số',
            'retest_fee.min' => 'Học phí phải lớn hơn 0',
            'id_khung.required' => 'Mã chương trình không được bỏ trống',
            'id_khung.numeric' => 'Mã chương trình phải là số',
        ];
    }
}
