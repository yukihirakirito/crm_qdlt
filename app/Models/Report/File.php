<?php

namespace App\Models\Report;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    use HasFactory;
    
    protected $table = 'files';
    public $timestamps = true;
    protected $fillable = ['id', 'name', 'url', 'status', 'type'];
}
