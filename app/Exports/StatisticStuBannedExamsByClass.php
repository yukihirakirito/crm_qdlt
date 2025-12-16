<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class StatisticStuBannedExamsByClass implements FromView, ShouldAutoSize
{
    private $data;
    public function __construct($data)
    {
        $this->data = $data;
    }

    public function view(): View
    {
        $view_name = 'excel.eos.statistic_stu_banned_exams_by_class';
        return view($view_name, [
            'data' => $this->data,
        ]);
    }

}
