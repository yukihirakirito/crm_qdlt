<?php

namespace App\Models\BHYT;


use Illuminate\Database\Eloquent\Model;

class InfoCountry extends Model
{
    protected $table = 'info_country';
    protected $fillabale = [
        'country_name',
        'country_code',
    ];

    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }
}
