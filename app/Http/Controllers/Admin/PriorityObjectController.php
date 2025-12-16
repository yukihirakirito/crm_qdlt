<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PriorityObject;
use App\Imports\PriorityObjectImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class PriorityObjectController extends Controller
{
    public function index(Request $request)
    {
        $query = PriorityObject::query();

        // Search filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('student_code', 'like', "%{$search}%")
                  ->orWhere('student_name', 'like', "%{$search}%")
                  ->orWhere('priority_type', 'like', "%{$search}%");
            });
        }

        if ($request->filled('priority_type')) {
            $query->where('priority_type', $request->priority_type);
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

        $priorityObjects = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.priority-objects.index', compact('priorityObjects'));
    }

    public function create()
    {
        return view('admin.priority-objects.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'student_code' => 'required|string|max:50',
            'student_name' => 'required|string|max:255',
            'priority_type' => 'required|string|max:100',
            'term_code' => 'required|string|max:50',
            'academic_year' => 'required|string|max:20',
            'priority_percentage' => 'nullable|numeric|min:0|max:100',
            'priority_amount' => 'nullable|numeric|min:0',
            'document_date' => 'nullable|date',
            'valid_from' => 'nullable|date',
            'valid_to' => 'nullable|date|after_or_equal:valid_from',
            'status' => 'required|integer|in:0,1,2'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }


        $data = $request->all();
        $data['created_by'] = auth()->user()->name;

        PriorityObject::create($data);

        return redirect()->route('admin.priority-objects.index')
            ->with('success', 'Thêm đối tượng ưu tiên thành công');
    }

    public function show(PriorityObject $priorityObject)
    {
        return view('admin.priority-objects.show', compact('priorityObject'));
    }

    public function edit(PriorityObject $priorityObject)
    {
        return view('admin.priority-objects.edit', compact('priorityObject'));
    }

    public function update(Request $request, PriorityObject $priorityObject)
    {
        $validator = Validator::make($request->all(), [
            'student_code' => 'required|string|max:50',
            'student_name' => 'required|string|max:255',
            'priority_type' => 'required|string|max:100',
            'term_code' => 'required|string|max:50',
            'academic_year' => 'required|string|max:20',
            'priority_percentage' => 'nullable|numeric|min:0|max:100',
            'priority_amount' => 'nullable|numeric|min:0',
            'document_date' => 'nullable|date',
            'valid_from' => 'nullable|date',
            'valid_to' => 'nullable|date|after_or_equal:valid_from',
            'status' => 'required|integer|in:0,1,2'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Check for duplicates (excluding current record)
        $existing = PriorityObject::where('student_code', $request->student_code)
            ->where('priority_type', $request->priority_type)
            ->where('term_code', $request->term_code)
            ->where('id', '!=', $priorityObject->id)
            ->first();

        if ($existing) {
            return redirect()->back()
                ->withErrors(['duplicate' => 'Sinh viên đã có đối tượng ưu tiên này trong học kỳ này'])
                ->withInput();
        }

        $priorityObject->update($request->all());

        return redirect()->route('admin.priority-objects.index')
            ->with('success', 'Cập nhật đối tượng ưu tiên thành công');
    }

    public function destroy(PriorityObject $priorityObject)
    {
        $priorityObject->delete();

        return redirect()->route('admin.priority-objects.index')
            ->with('success', 'Xóa đối tượng ưu tiên thành công');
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
            $import = new PriorityObjectImport();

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
            'loai_doi_tuong_uu_tien',
            'mo_ta_chi_tiet',
            'ty_le_uu_tien',
            'so_tien_uu_tien',
            'so_giay_to',
            'ngay_cap_giay_to',
            'noi_cap_giay_to',
            'hieu_luc_tu_ngay',
            'hieu_luc_den_ngay',
            'ghi_chu'
        ];

        $sampleData = [
            'SV001',
            'con_liet_si',
            'Con liệt sĩ được ưu tiên học phí',
            '100',
            '5000000',
            'LS001',
            '2020-01-15',
            'Bộ Lao động Thương binh và Xã hội',
            '2024-09-01',
            '2025-06-30',
            'Ưu tiên học phí 100%'
        ];

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Dòng 1: Headers (không dấu + gạch dưới)
        $sheet->fromArray($fieldNames, null, 'A1');

        // Dòng 2: Sample Data
        $sheet->fromArray($sampleData, null, 'A2');

        // Style cho header
        $highestCol = $sheet->getHighestColumn();
        $sheet->getStyle("A1:{$highestCol}1")->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => '000000']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'FFF2CC'] // vàng nhạt
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ]);

        // Auto-size cột
        foreach (range('A', $highestCol) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = "template_doi_tuong_uu_tien.xlsx";

        return response()->streamDownload(function() use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
