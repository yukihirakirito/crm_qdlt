<?php

namespace App\Models\Fu;

use Illuminate\Database\Eloquent\Model;

class RetestTempPlan extends Model
{
    protected $table = 'fu_retest_temp_plan';
    protected $fillable = ['id','data'];
    public $timestamps = false;
    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }
}
