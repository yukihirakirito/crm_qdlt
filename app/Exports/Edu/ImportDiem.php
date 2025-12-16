<?php

namespace App\Exports\Edu;

use App\Exports\Graduation\BangDiemDoiSoat;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ImportDiem implements WithMultipleSheets
{
    private $group_id;

    public function __construct($group_id)
    {
        $this->group_id = $group_id;
    }

    public function sheets(): array
    {
        $group_id = $this->group_id;
        $sheets = [];
        $sheets[] = new ImportDiemSheet1($group_id);

        return $sheets;
    }
}
