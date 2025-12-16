<?php

namespace App\Models\Fu;

use Illuminate\Database\Eloquent\Model;

class Slot extends Model
{
    protected $table = 'slot';
    public $timestamps = false;
    protected $fillable = [
        'slot_id',
        'slot_start',
        'slot_end',
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
    }
}
