<?php

namespace App\Models\Fu;

use Illuminate\Database\Eloquent\Model;

class UserLevel extends Model
{
    protected $table = 'user_level';

    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }
}
