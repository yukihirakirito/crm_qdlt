<?php

namespace App\Exports\GradeBook;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;

class GradeBookAdministrativeClass implements FromView, ShouldAutoSize, WithTitle
{
    private $students;
    private $mon_hoc_trong_khung;
    private $class;
    private $view_name;
    private $term;
    private $period;

    public function __construct($students, $mon_hoc_trong_khung, $class, $view_name, $term=null, $period=null)
    {
        $this->students = $students;
        $this->mon_hoc_trong_khung = $mon_hoc_trong_khung;
        $this->class = $class;
        $this->term = $term;
        $this->view_name = $view_name;
        $this->period = $period;
    }

    public function view() : View
    {
        $term_name = $this->term ? $this->term->term_name : '';
        $term_name =  \Str::upper(\Str::before($term_name, ' ('));
        $year = $this->term ? $this->term->year : '';
        $period_ordering = $this->period ? $this->period->ordering : '';
        return view($this->view_name, [
            'mon_hoc_trong_khung' => $this->mon_hoc_trong_khung,
            'students' => $this->students,
            'class' => $this->class,
            'term' => $this->term,
            'term_name' => $term_name,
            'year' => $year,
            'period_ordering' => $period_ordering,
        ]);
    }

    public function title(): string
    {
        return $this->class->name;
    }
}
