<?php

namespace App\Models\Dra;

use Illuminate\Database\Eloquent\Model;

class QldtPermission extends Model
{
    protected $table = 'qldt_permission';
    protected $fillable = [
        'code',
        'level_1',
        'level_1_code',
        'level_2',
        'level_2_code',
        'level_3',
        'level_3_code',
        'action',
        'action_code',
    ];
    public $timestamps = false;

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
    }
}
