<?php

namespace App\Models\T7;

use Illuminate\Database\Eloquent\Model;

class SyllabusPlan extends Model
{
    protected $table = 't7_syllabus_plan';
    protected $fillable = [];
    public $timestamps = false;

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
    }
}
