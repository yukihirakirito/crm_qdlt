<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class PolicyObjectTemplateExport implements FromArray, WithTitle
{
    public function array(): array
    {
        $fields = [
            'ma_sinh_vien',
            'ho_ten_sinh_vien',
            'lop',
            'nganh_hoc',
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
            'hoc_bong_khuyenkhich',
            'Hoc bong khuyen khich hoc tap',
            '100',
            '3000000',
            'hoc_ky',
            'GPA >= 3.2 va khong co mon nao duoi 2.0',
            '3.2',
            'Gia dinh binh thuong',
            '15000000',
            'HB001',
            '2024-08-15',
            'Phong Cong tac sinh vien',
            '2024-09-01',
            '2025-01-31',
            'HK1_2024',
            '2024-2025',
            '1',
            'Hoc bong xuat sac'
        ];

        return [
            $fields,
            $sample,
        ];
    }

    public function title(): string
    {
        return 'policy_objects_template';
    }
}

