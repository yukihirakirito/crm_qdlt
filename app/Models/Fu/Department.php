<?php

namespace App\Models\Fu;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $table = 'department';
    public $timestamps = false;
    protected $fillable = [
        'department_name',
        'dean',
        'associate_dean',
        'customization',
        'education_system'
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
    }
}
