<?php

namespace App\Exports\Graduation;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;

class InBangDiem implements FromView
{
    public function view() : View
    {
        return view('pdf.in_bang_diem');
    }
}
