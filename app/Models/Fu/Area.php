<?php

namespace App\Models\Fu;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    protected $table = 'area';
    public $timestamps = false;

    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }
    public function rooms()
    {
        return $this->hasMany('App\Models\Fu\Room','area_id','id');
    }
}
