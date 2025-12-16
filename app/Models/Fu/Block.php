<?php

namespace App\Models\Fu;

use Illuminate\Database\Eloquent\Model;

class Block extends Model
{
    protected $table = 'block';

    public $timestamps = false;

    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }
}
