<?php

namespace App\Models\Fu;

use Illuminate\Database\Eloquent\Model;

class ActivityLeader extends Model
{
    protected $table = 'activity_leaders';
    protected $fillable = ['activity_id','leader_login'];
    public $timestamps = false;
    protected $attributes = [
    ];

    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }
}
