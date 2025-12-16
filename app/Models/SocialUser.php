<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialUser extends Model
{
    protected $table = 'social_users';
    protected $fillable = ['provider_id','sender_id','student_login','provider_type','name'];
    
}
