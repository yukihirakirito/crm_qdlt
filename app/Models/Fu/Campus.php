<?php

namespace App\Models\Fu;

use Illuminate\Database\Eloquent\Model;

class Campus extends Model
{
    protected $table = 'fu_campus';

    static public function getSignature($campusCode)
    {
        return [
            'campus_name' => env('CAMPUS_NAME'),
            'headmaster_name' => env('HEADMASTER_NAME'),
            'headmaster_image' => env('HEADMASTER_IMAGE'),
        ];
    }
}
