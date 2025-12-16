<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class GuardianTemplateExport implements FromArray, WithHeadings, ShouldAutoSize
{
    public function headings(): array
    {
        return [
            'ma_sinh_vien',        // Bắt buộc: user_code sinh viên
            'ho_ten',              // Bắt buộc: họ tên liên hệ (Bố/Mẹ/Người giám hộ)
            'cmnd_cccd_ho_chieu',  // CMND/CCCD/Hộ chiếu (bắt buộc)
            'ngay_cap',            // Ngày cấp (dd-mm-yyyy)
            'noi_cap',             // Nơi cấp
            'so_dien_thoai',       // Số điện thoại liên hệ (bắt buộc)
        ];
    }

    public function array(): array
    {
        return [
            ['SV001', 'Nguyen Thi A', '012345678901', '01-02-2015', 'CA TP HN', '0912345678'],
            ['SV001', 'Tran Van B',   '012345678902', '15-03-2016', 'CA TP HCM', '0987654321'],
            ['SV002', 'Le Van C',     'C12345678',    '20-07-2017', 'Cuc QLXNC', '0933333333'],
        ];
    }
}

