<?php

namespace App\Models\Sms;

use Illuminate\Database\Eloquent\Model;

class StudentSmsList extends Model
{
    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }
    protected $table = 'student_sms_list';
}
