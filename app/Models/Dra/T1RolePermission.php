<?php

namespace App\Models\Dra;

use Illuminate\Database\Eloquent\Model;

class T1RolePermission extends Model
{
    protected $table = 'role_permission';
    protected $fillable = ['role_id','permission_id'];
    public $timestamps = false;

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
    }
}
