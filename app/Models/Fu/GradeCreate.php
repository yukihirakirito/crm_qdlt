<?php

namespace App\Models\Fu;

use Illuminate\Database\Eloquent\Model;

class GradeCreate extends Model
{
    protected $table = 'khoa_nhap_hoc';

    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }
}
