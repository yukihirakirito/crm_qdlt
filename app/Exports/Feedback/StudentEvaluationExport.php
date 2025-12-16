<?php

namespace App\Exports\Feedback;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class StudentEvaluationExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'STT',
            'Mã sinh viên',
            'Tên sinh viên',
            'Mã lớp',
            'Tên lớp',
            'Mã môn học',
            'Tên môn học',
            'Mã giảng viên',
            'Tên giảng viên',
            'Bộ môn',
            'Ngày đánh giá',
            'Kết quả học tập',
            'Tham gia lớp học',
            'Chất lượng bài tập',
            'Kỹ năng làm việc nhóm',
            'Kỹ năng giao tiếp',
            'Thái độ và hành vi',
            'Tính đúng giờ',
            'Tính sáng tạo',
            'Giải quyết vấn đề',
            'Tiến bộ cải thiện',
            'Điểm tổng kết',
            'Xếp loại',
            'Điểm trung bình kỹ năng',
            'Điểm mạnh',
            'Điểm yếu',
            'Khuyến nghị',
            'Nhận xét chung',
            'Trạng thái',
            'Ngày tạo',
            'Ngày cập nhật'
        ];
    }

    public function map($row): array
    {
        static $index = 0;
        $index++;

        // Calculate average skill score
        $skills = [
            $row->academic_performance,
            $row->class_participation,
            $row->assignment_quality,
            $row->teamwork_skills,
            $row->communication_skills,
            $row->attitude_behavior,
            $row->punctuality,
            $row->creativity,
            $row->problem_solving,
            $row->improvement_progress
        ];

        $validScores = array_filter($skills, function($score) {
            return !is_null($score) && $score > 0;
        });

        $averageSkillScore = count($validScores) > 0 ? round(array_sum($validScores) / count($validScores), 1) : '';

        // Student full name
        $studentFullName = trim($row->student_surname . ' ' . $row->student_middlename . ' ' . $row->student_givenname);
        
        // Teacher full name
        $teacherFullName = trim($row->teacher_surname . ' ' . $row->teacher_middlename . ' ' . $row->teacher_givenname);

        // Status
        $status = '';
        if ($row->is_published && $row->is_final) {
            $status = 'Đã hoàn thành';
        } elseif ($row->is_final) {
            $status = 'Chờ công bố';
        } else {
            $status = 'Đang đánh giá';
        }

        return [
            $index,
            $row->student_code ?? '',
            $studentFullName,
            $row->groupid ?? '',
            $row->group_name ?? '',
            $row->subject_code ?? '',
            $row->subject_name ?? '',
            $row->teacher_login ?? '',
            $teacherFullName,
            $row->department_name ?? '',
            $row->evaluation_date ? $row->evaluation_date->format('d/m/Y') : '',
            $row->academic_performance ?? '',
            $row->class_participation ?? '',
            $row->assignment_quality ?? '',
            $row->teamwork_skills ?? '',
            $row->communication_skills ?? '',
            $row->attitude_behavior ?? '',
            $row->punctuality ?? '',
            $row->creativity ?? '',
            $row->problem_solving ?? '',
            $row->improvement_progress ?? '',
            $row->overall_score ? number_format($row->overall_score, 1) : '',
            $row->overall_rating ?? '',
            $averageSkillScore,
            $row->strengths ?? '',
            $row->weaknesses ?? '',
            $row->recommendations ?? '',
            $row->general_comments ?? '',
            $status,
            $row->created_at ? $row->created_at->format('d/m/Y H:i') : '',
            $row->updated_at ? $row->updated_at->format('d/m/Y H:i') : ''
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header style
        $sheet->getStyle('A1:AG1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4472C4']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ]);

        // Data rows style
        $lastRow = $this->data->count() + 1;
        $sheet->getStyle("A2:AG{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CCCCCC']
                ]
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER
            ]
        ]);

        // Center align numeric columns
        $numericColumns = ['A', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z'];
        foreach ($numericColumns as $col) {
            $sheet->getStyle("{$col}2:{$col}{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        // Auto-fit row height
        for ($i = 1; $i <= $lastRow; $i++) {
            $sheet->getRowDimension($i)->setRowHeight(-1);
        }

        return [];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,   // STT
            'B' => 12,  // Mã sinh viên
            'C' => 25,  // Tên sinh viên
            'D' => 10,  // Mã lớp
            'E' => 20,  // Tên lớp
            'F' => 12,  // Mã môn học
            'G' => 30,  // Tên môn học
            'H' => 12,  // Mã giảng viên
            'I' => 25,  // Tên giảng viên
            'J' => 20,  // Bộ môn
            'K' => 12,  // Ngày đánh giá
            'L' => 10,  // Kết quả học tập
            'M' => 10,  // Tham gia lớp học
            'N' => 10,  // Chất lượng bài tập
            'O' => 10,  // Kỹ năng làm việc nhóm
            'P' => 10,  // Kỹ năng giao tiếp
            'Q' => 10,  // Thái độ và hành vi
            'R' => 10,  // Tính đúng giờ
            'S' => 10,  // Tính sáng tạo
            'T' => 10,  // Giải quyết vấn đề
            'U' => 10,  // Tiến bộ cải thiện
            'V' => 12,  // Điểm tổng kết
            'W' => 12,  // Xếp loại
            'X' => 12,  // Điểm trung bình kỹ năng
            'Y'  => 30, // Điểm mạnh
            'Z'  => 30, // Điểm yếu
            'AA' => 30, // Khuyến nghị
            'AB' => 30, // Nhận xét chung
            'AC' => 15, // Trạng thái
            'AD' => 15, // Ngày tạo
            'AE' => 15  // Ngày cập nhật
        ];
    }
}
