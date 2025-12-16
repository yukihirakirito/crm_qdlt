<?php

namespace App\Models\BHYT;


use Illuminate\Database\Eloquent\Model;

class InfoSubDistrict extends Model
{
    protected $table = 'info_subdistrict';
    protected $fillabale = [
        'subdistrict_code',
        'subdistrict_name',
        'district_code',
        'filter_subdistrict',
    ];

    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }
}
