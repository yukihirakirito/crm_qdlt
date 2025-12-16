<?php

namespace App\Models\Fu;

use App\Models\Sms\Account;
use App\Models\T7\CourseResult;
use Illuminate\Database\Eloquent\Model;

class GroupMember extends Model
{
    protected $table = 'group_member';
    protected $fillable = ['groupid','member_login','user_code','date','note'];
    public $timestamps = false;


    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
    }

    public function user()
    {
        return $this->belongsTo('App\User', 'member_login', 'user_login');
    }

    public function group()
    {
        return $this->belongsTo('App\Models\Fu\Group', 'groupid','id');
    }

    public function my_phone()
    {
        return $this->hasOne(Account::class,'student_login','member_login')->where('owner_type', 0);
    }

}
