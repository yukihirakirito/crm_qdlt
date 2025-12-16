<?php

namespace App\Models\Iaps;

// use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class GraduationTop extends Model
{
    // use HasFactory;
    protected $table = 'graduation_top';
    
    protected $fillable = [
        'id',
        'name',
        'term_id',
        'locked',
        'note',
        'is_sync',
        'created_at',
        'updated_at'
    ];
}
