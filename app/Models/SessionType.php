<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SessionType extends Model
{
    protected $table = 'session_type';
    public $timestamps = false;
    protected $fillable = ['order', 'session_type', 'description', 'is_exam', 'is_practice', 'is_online'];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
    }
}
