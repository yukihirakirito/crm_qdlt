<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RelearnOnlineTransaction extends Model
{
    protected $table = 'relearn_online_transactions';
    protected $fillable = ['user_code','subject_code','type','term_name','created_by'];

    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }
}
