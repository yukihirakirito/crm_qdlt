<?php

namespace App\Exports\Feedback;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class FeedbackExport implements FromView
{
    private $datas;
    private $stat;

    public function __construct($datas, $stat)
    {
        $this->datas = $datas;
        $this->stat = $stat;
    }

    public function view(): View
    {
        return view('excel.feedback.feedback_student', [
            'datas' => $this->datas,
            'stat' => $this->stat,
        ]);
    }
}
