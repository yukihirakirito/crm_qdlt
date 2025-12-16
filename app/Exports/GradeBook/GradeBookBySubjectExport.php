<?php

namespace App\Exports\GradeBook;

use Illuminate\Contracts\View\View;
use App\Models\T7\CourseGrade as T7CourseGrade;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;

class GradeBookBySubjectExport implements FromView, ShouldAutoSize, WithTitle
{
    private $group;
    private $group_name;
    private $class;
    public function __construct($group, $group_name, $class)
    {
        $this->group = $group;
        $this->group_name = $group_name;
        $this->class = $class;
    }

    public function view(): View
    {
        $view_name = 'excel.gradebook.administrative_class.gradebook_by_subject';
        return view($view_name, [
            'group' => $this->group,
            'students' => $this->group->students,
            'grade_filter' => $this->group->grade_filter,
            'grade_groups' => $this->group->group_grades,
            'class' => $this->class,
        ]);
    }

    public function title(): string
    {
        return $this->group_name;
    }
}
