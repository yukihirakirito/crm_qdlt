<?php

namespace App\Models\Fee;

use Illuminate\Database\Eloquent\Model;

class PlanDetail extends Model
{
    protected $table = 'fee_plan_details';
    protected $fillable = ['fee_plan_id','ki_thu','type_fee','amount','discount','version'];

    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }
}
