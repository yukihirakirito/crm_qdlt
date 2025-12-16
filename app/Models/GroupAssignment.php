<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupAssignment extends Model
{
    protected $table = 'group_assignment';
    protected $fillable = ['id', 'group_id', 'student_login', 'alias', 'lastmodifier_login'];

    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }
}
