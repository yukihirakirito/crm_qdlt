<?php

namespace App\Exports\GradeBook;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;

class GradeGroupSheet implements FromView, WithTitle
{
    public $group;
    public $grade_type;
    public function __construct($group, $grade_type) {
        $this->group = $group;
        $this->grade_type = $grade_type;
    }

    public function view(): View
    {
        if ($this->grade_type == 'draft') {
            return view('excel.gradebook.administrative_class.notebook_by_class', [
                'group' => $this->group,
                'students' => $this->group->students,
                'grade_filter' => $this->group->grade_filter,
                'grade_groups' => $this->group->group_grades,
            ]);
        }
        return view('excel.gradebook.administrative_class.gradebook_by_class', [
            'group' => $this->group,
            'students' => $this->group->students,
            'grade_filter' => $this->group->grade_filter,
            'grade_groups' => $this->group->group_grades,
        ]);
    }

    public function title(): string
    {
        return $this->group->group_name; // hoặc giới hạn độ dài nếu cần
    }
}
