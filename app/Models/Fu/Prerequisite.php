<?php

namespace App\Models\Fu;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prerequisite extends Model
{
    use HasFactory;
    protected $fillable = [
        "subject_code",
        "subject_name",
        "subject_code_require",
        "subject_name_require",
        "passed",
        "pull_insert",
        "pull_last_update"
    ];
    protected $table = 'prerequisite';
    
    public $timestamps = false;
}
