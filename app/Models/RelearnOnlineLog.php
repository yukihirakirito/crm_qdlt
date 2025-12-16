<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RelearnOnlineLog extends Model
{
    protected $table = 'relearn_online_logs';
    protected $fillable = ['title','description','created_by'];

    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }
}
