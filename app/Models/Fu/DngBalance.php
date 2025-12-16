<?php

namespace App\Models\Fu;

use Illuminate\Database\Eloquent\Model;

class DngBalance extends Model
{
    protected $table = 'dng_balance';
    protected $fillable = ['id','user_login','balance'];
    public $timestamps = true;

    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }
}
