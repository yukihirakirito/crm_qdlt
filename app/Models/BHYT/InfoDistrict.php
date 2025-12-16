<?php

namespace App\Models\BHYT;


use Illuminate\Database\Eloquent\Model;

class InfoDistrict extends Model
{
    protected $table = 'info_district';
    protected $fillabale = [
        'provine_code',
        'district_name',
        'district_code',
        'filter_district',
    ];

    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }
}
