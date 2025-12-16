<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class PriorityObjectTemplateExport implements FromArray, WithTitle
{
    public function array(): array
    {
        $fields = [
            'ma_sinh_vien',
            'ho_ten_sinh_vien',
            'lop',
            'nganh_hoc',
            'loai_doi_tuong_uu_tien',
            'mo_ta_chi_tiet',
            'ty_le_uu_tien',
            'so_tien_uu_tien',
            'so_giay_to',
            'ngay_cap_giay_to',
            'noi_cap_giay_to',
            'hieu_luc_tu_ngay',
            'hieu_luc_den_ngay',
            'ma_hoc_ky',
            'nam_hoc',
            'trang_thai',
            'ghi_chu',
        ];

        $sample = [
            'SV001',
            'Nguyen Van An',
            'CNTT01',
            'Cong nghe thong tin',
            'con_liet_si',
            'Con liet si duoc uu tien hoc phi',
            '100',
            '5000000',
            'LS001',
            '2020-01-15',
            'Bo Lao dong Thuong binh va Xa hoi',
            '2024-09-01',
            '2025-06-30',
            'HK1_2024',
            '2024-2025',
            '1',
            'Uu tien hoc phi 100%'
        ];

        return [
            $fields,
            $sample,
        ];
    }

    public function title(): string
    {
        return 'priority_objects_template';
    }
}

