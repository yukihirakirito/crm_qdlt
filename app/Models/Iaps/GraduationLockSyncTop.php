<?php

namespace App\Models\Iaps;

// use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class GraduationLockSyncTop extends Model
{
    // use HasFactory;
    protected $table = 'graduation_lock_sync_top';
    
    protected $fillable = [
        'id',
        'graduation_top_id',
        'user_login',
        'is_locked',
        'type_lock',
        'reason_lock',
        'created_at',
        'updated_at'
    ];
}
