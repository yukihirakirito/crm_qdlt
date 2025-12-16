<?php

namespace App\Models\T7;

use Illuminate\Database\Eloquent\Model;

class GradeSyllabus extends Model
{
    protected $table = 'grade_syllabus';
    public $timestamps = false;

    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }
}
