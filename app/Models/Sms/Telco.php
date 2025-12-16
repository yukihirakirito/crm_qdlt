<?php

namespace App\Models\Sms;

use Illuminate\Database\Eloquent\Model;

class Telco extends Model
{
    protected $table = 'telco';
    protected $fillable = ['id','code','name'] ;
    public $timestamps = false;
}
