<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kithu extends Model
{
    protected $table = 'ki_thu';
    public $timestamps = false;

    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }
}
