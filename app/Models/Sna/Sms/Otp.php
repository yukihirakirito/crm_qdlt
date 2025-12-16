<?php

namespace App\Models\Sna\Sms;

use Illuminate\Database\Eloquent\Model;

class Otp extends Model
{
    protected $table = 'sna_sms_otp';
    protected $fillable = ['user_login','phone_number','otp','telco'];
    public $timestamps = false;

    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }
}
