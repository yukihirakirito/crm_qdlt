<?php

namespace App\Models\Sms;

use Illuminate\Database\Eloquent\Model;

class StudentSmsPermission extends Model
{
    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }
    protected $table = 'student_sms_permission';
    protected $fillable = ['user_login', 'role_id'];
    public $timestamps = false;
}
