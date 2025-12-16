<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LQueue extends Model
{
    protected $table = 'queues';
    protected $fillable = ['title','description','target','created_by','status','file_name','file_type'];

    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }
}
