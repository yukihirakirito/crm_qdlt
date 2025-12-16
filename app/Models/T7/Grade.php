<?php

namespace App\Models\T7;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $table = 't7_grade';
    public $timestamps = false;

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
    }
}
