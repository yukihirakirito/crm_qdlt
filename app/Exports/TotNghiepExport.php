<?php

namespace App\Exports;

use App\Models\Fu\Graduation;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;

class TotNghiepExport implements FromView
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Graduation::all();
    }

    public function view(): View
    {
        return view('excel.graduation.tot_nghiep');
    }
}
