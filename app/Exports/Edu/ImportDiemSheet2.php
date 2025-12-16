<?php

namespace App\Exports\Edu;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;

class ImportDiemSheet2 implements FromView, ShouldAutoSize, WithTitle
{
    public function view(): View
    {
        return view('excel.edu.import_diem_sheet2');
    }

    public function title(): string
    {
        return 'Import điểm';
    }
}
