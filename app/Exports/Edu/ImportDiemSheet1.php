<?php

namespace App\Exports\Edu;

use App\Http\Controllers\Admin\GroupController;
use App\Models\Fu\Group;
use App\Models\T7\Grade;
use App\Models\T7\GradeGroup;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ImportDiemSheet1 implements FromView, ShouldAutoSize
{
    private $group_id;

    public function __construct($group_id)
    {
        $this->group_id = $group_id;
    }

    public function view(): View
    {
        $group = Group::find($this->group_id);

        GroupController::gradeScore($group);

        return view('excel.edu.import_diem_sheet1', [
            'grades' => $group->grade_filter,
            'group' => $group,
        ]);
    }
}
