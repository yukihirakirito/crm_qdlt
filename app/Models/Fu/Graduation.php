<?php

namespace App\Models\Fu;

use Illuminate\Database\Eloquent\Model;

class Graduation extends Model
{
    protected $table = 'graduation';

    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }
}
