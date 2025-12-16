<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class TeacherStaffUserTemplateExport implements FromArray, WithHeadings, ShouldAutoSize
{
    public function headings(): array
    {
        return [
            'ma_can_bo_giang_vien','ho','ten_dem','ten','ngay_sinh','noi_sinh','gioi_tinh','so_dien_thoai','email','cmt','dan_toc','ton_giao','quoc_tich','dia_chi_lien_he','tinh_thanh_pho','quan_huyen','xa_phuong'
        ];
    }

    public function array(): array
    {
        return [
            ['GV001','Le','Van','Cuong','10-12-1985','Da Nang',1,'0901234567','gv001@email.com','001234567893','Kinh','Khong','Viet Nam','789 Duong Tran Phu','Da Nang','Hai Chau','Phuong Thach Thang'],
            ['CB001','Pham','Thi','Dung','05-09-1988','Can Tho',0,'0976543210','cb001@email.com','001234567894','Kinh','Khong','Viet Nam','321 Duong Hung Vuong','Can Tho','Ninh Kieu','Phuong An Hoa'],
        ];
    }
}

