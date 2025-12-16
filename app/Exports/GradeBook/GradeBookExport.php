<?php

namespace App\Exports\GradeBook;

use Illuminate\Contracts\View\View;
use App\Models\T7\CourseGrade as T7CourseGrade;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class GradeBookExport implements WithMultipleSheets
{
    private $groups;
    private $class;
    
    public function __construct($groups, $class)
    {
        $this->groups = $groups;
        $this->class = $class;
    }


    public function sheets(): array
    {
        $sheets = [];

        foreach ($this->groups as $group) {
            $group_name = $group->group_name;
            $sheets[] = new GradeBookBySubjectExport($group, $group_name, $this->class);
        }

        return $sheets;
    }
}
