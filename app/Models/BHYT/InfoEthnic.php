<?php

namespace App\Models\BHYT;


use Illuminate\Database\Eloquent\Model;

class InfoEthnic extends Model
{
    protected $table = 'info_ethnic';
    protected $fillabale = [
        'ethnic_name',
        'ethnic_code',
    ];

    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }
}
