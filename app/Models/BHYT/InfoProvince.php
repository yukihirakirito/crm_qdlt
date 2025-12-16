<?php

namespace App\Models\BHYT;


use Illuminate\Database\Eloquent\Model;

class InfoProvince extends Model
{
    protected $table = 'info_province';
    protected $fillabale = [
        'province_code',
        'province_name',
    ];


    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }
}
