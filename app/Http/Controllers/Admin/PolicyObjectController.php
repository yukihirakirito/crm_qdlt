<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PolicyObject;
use App\Imports\PolicyObjectImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class PolicyObjectController extends Controller
{
    public function index(Request $request)
    {
        $query = PolicyObject::query();

        // Search filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('student_code', 'like', "%{$search}%")
                  ->orWhere('student_name', 'like', "%{$search}%")
                  ->orWhere('policy_type', 'like', "%{$search}%");
            });
        }

        if ($request->filled('policy_type')) {
            $query->where('policy_type', $request->policy_type);
        }

        if ($request->filled('term_code')) {
            $query->where('term_code', $request->term_code);
        }

        if ($request->filled('academic_year')) {
            $query->where('academic_year', $request->academic_year);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $policyObjects = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.policy-objects.index', compact('policyObjects'));
    }

    public function create()
    {
        return view('admin.policy-objects.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'student_code' => 'required|string|max:50',
            'student_name' => 'required|string|max:255',
            'policy_type' => 'required|string|max:100',
            'term_code' => 'required|string|max:50',
            'academic_year' => 'required|string|max:20',
            'support_percentage' => 'nullable|numeric|min:0|max:100',
            'support_amount' => 'nullable|numeric|min:0',
            'min_gpa' => 'nullable|numeric|min:0|max:4',
            'family_income' => 'nullable|numeric|min:0',
            'document_date' => 'nullable|date',
            'valid_from' => 'nullable|date',
            'valid_to' => 'nullable|date|after_or_equal:valid_from',
            'status' => 'required|integer|in:0,1,2,3'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }



        $data = $request->all();
        $data['created_by'] = auth()->user()->name;

        PolicyObject::create($data);

        return redirect()->route('admin.policy-objects.index')
            ->with('success', 'Thêm đối tượng chính sách thành công');
    }

    public function show(PolicyObject $policyObject)
    {
        return view('admin.policy-objects.show', compact('policyObject'));
    }

    public function edit(PolicyObject $policyObject)
    {
        return view('admin.policy-objects.edit', compact('policyObject'));
    }

    public function update(Request $request, PolicyObject $policyObject)
    {
        $validator = Validator::make($request->all(), [
            'student_code' => 'required|string|max:50',
            'student_name' => 'required|string|max:255',
            'policy_type' => 'required|string|max:100',
            'term_code' => 'required|string|max:50',
            'academic_year' => 'required|string|max:20',
            'support_percentage' => 'nullable|numeric|min:0|max:100',
            'support_amount' => 'nullable|numeric|min:0',
            'min_gpa' => 'nullable|numeric|min:0|max:4',
            'family_income' => 'nullable|numeric|min:0',
            'document_date' => 'nullable|date',
            'valid_from' => 'nullable|date',
            'valid_to' => 'nullable|date|after_or_equal:valid_from',
            'status' => 'required|integer|in:0,1,2,3'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }



        $policyObject->update($request->all());

        return redirect()->route('admin.policy-objects.index')
            ->with('success', 'Cập nhật đối tượng chính sách thành công');
    }

    public function destroy(PolicyObject $policyObject)
    {
        $policyObject->delete();

        return redirect()->route('admin.policy-objects.index')
            ->with('success', 'Xóa đối tượng chính sách thành công');
    }

    public function import(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'File không hợp lệ',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $import = new PolicyObjectImport();

            // Transaction: nếu có bất kỳ lỗi nào trong quá trình import, rollback toàn bộ
            DB::beginTransaction();
            Excel::import($import, $request->file('file'));

            // Nếu có lỗi ở bất kỳ dòng nào, coi toàn bộ import là thất bại và rollback
            if ($import->getErrorCount() > 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => "Import thất bại. Có {$import->getErrorCount()} dòng lỗi. Không có dữ liệu nào được ghi.",
                    'results' => [
                        'success_count' => 0,
                        'error_count' => $import->getErrorCount(),
                        'total_processed' => count($import->getResults()),
                        'errors' => $import->getErrors(),
                        'results' => $import->getResults()
                    ]
                ], 422);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Import hoàn tất. Thành công: {$import->getSuccessCount()}, Lỗi: 0",
                'results' => [
                    'success_count' => $import->getSuccessCount(),
                    'error_count' => 0,
                    'total_processed' => count($import->getResults()),
                    'errors' => [],
                    'results' => $import->getResults()
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi import: ' . $e->getMessage()
            ], 500);
        }
    }

  public function exportTemplate()
    {
        $fieldNames = [
            'ma_sinh_vien',
            'loai_chinh_sach',
            'mo_ta_chinh_sach',
            'ty_le_ho_tro',
            'so_tien_ho_tro',
            'tan_suat_ho_tro',
            'dieu_kien_du_tieu_chuan',
            'diem_gpa_toi_thieu',
            'hoan_canh_gia_dinh',
            'thu_nhap_gia_dinh',
            'so_giay_to',
            'ngay_cap_giay_to',
            'noi_cap_giay_to',
            'hieu_luc_tu_ngay',
            'hieu_luc_den_ngay',
            'ghi_chu'
        ];

        $sampleData = [
            'SV001',
            'hoc_bong_khuyenkhich',
            'Học bổng khuyến khích học tập',
            '100',
            '3000000',
            'hoc_ky',
            'GPA >= 3.2 và không có môn nào dưới 2.0',
            '3.2',
            'Gia đình bình thường',
            '15000000',
            'HB001',
            '2024-08-15',
            'Phòng Công tác sinh viên',
            '2024-09-01',
            '2025-01-31',
            'Học bổng xuất sắc'
        ];

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Dòng 1: Header (không dấu + gạch dưới)
        $sheet->fromArray($fieldNames, null, 'A1');

        // Dòng 2: Sample Data
        $sheet->fromArray($sampleData, null, 'A2');

        // Tự động co giãn cột
        foreach (range('A', $sheet->getHighestColumn()) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = "template_doi_tuong_chinh_sach.xlsx";

        // Xuất file
        return response()->streamDownload(function() use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
