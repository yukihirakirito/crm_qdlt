<?php

namespace App\Exports\RelearnOnline;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;

class DanhSachThiLaiOnline implements FromView
{
    public function __construct($data)
    {
        $this->data = $data;
    }

    public function view(): View
    {
        return view('excel.relearn_online.danh_sach_thi_lai', [
            'relearns' => $this->data,
        ]);
    }
}
