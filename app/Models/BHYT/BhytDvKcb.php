<?php

namespace App\Models\BHYT;


use Illuminate\Database\Eloquent\Model;

class BhytDvKcb extends Model
{
    protected $table = 'bhyt_dv_kcb';
    protected $fillabale = [
        'kcb_code',
        'kcb_name',
    ];

    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }
}
