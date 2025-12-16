<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeedbackRoleUser extends Model
{
    protected $table = 'feedback_role_users';
    protected $fillable = ['role_id','user_login'];
    public $timestamps = false;

    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }
}
