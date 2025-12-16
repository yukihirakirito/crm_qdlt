<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class StudentUserTemplateExport implements FromArray, WithHeadings, ShouldAutoSize
{
    public function headings(): array
    {
        return [
            'ma_sinh_vien','ma_sinh_vien_cu','ho','ten_dem','ten','ngay_sinh','noi_sinh','gioi_tinh','so_dien_thoai','email','cmt','dan_toc','ton_giao','quoc_tich','dia_chi_lien_he','tinh_thanh_pho','quan_huyen','xa_phuong','thoi_gian_tuyen_sinh','trinh_do_van_hoa','hinh_thuc_tuyen_sinh','loai_hinh_dao_tao','hinh_thuc_dao_tao','doi_tuong_tuyen_sinh'
        ];
    }

    public function array(): array
    {
        return [
            ['SV001','MSVC01','Nguyen','Van','An','15-03-2002','Ha Noi',1,'0912345678','sv001@email.com','001234567890','Kinh','Khong','Viet Nam','123 Duong Nguyen Trai','Ha Noi','Dong Da','Phuong Lang Thuong','2024','THPT','Xet tuyen','Chinh quy','Tap trung','THPT'],
            ['SV002','MSVCU02','Tran','Thi','Mai','22-07-2003','Ho Chi Minh',0,'0987654321','sv002@email.com','001234567892','Kinh','Khong','Viet Nam','456 Duong Le Loi','Ho Chi Minh','Quan 1','Phuong Ben Nghe','2024','THPT','Xet tuyen','Chinh quy','Tap trung','THPT'],
        ];
    }
}

