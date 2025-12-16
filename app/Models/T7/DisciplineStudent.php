<?php

namespace App\Models\T7;

use Illuminate\Database\Eloquent\Model;

class DisciplineStudent extends Model
{
    protected $table = 't7_discipline_student';
    protected $fillable = ['discipline_id','student_login','reason'];
    public $timestamps = false;

    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }
}
