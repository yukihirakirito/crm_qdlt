<?php

namespace App\Imports;

use App\Models\T7\AcademicDecisionStudents;
use Maatwebsite\Excel\Concerns\ToModel;

class DropOutImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new DropOutStudent([
            //
        ]);
    }
}
