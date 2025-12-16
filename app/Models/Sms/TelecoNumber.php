<?php

namespace App\Models\Sms;

use Illuminate\Database\Eloquent\Model;

class TelecoNumber extends Model
{
    protected $table = 'teleco_number';
    protected $fillable = ['id','number','code','name'] ;
    public $timestamps = false;
}
