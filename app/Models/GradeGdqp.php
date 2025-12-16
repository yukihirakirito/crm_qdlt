<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GradeGdqp extends Model
{
    protected $table = 'grade_gdqp';
    protected $fillable = [];
    public $timestamps = false;

    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }
}
