<?php

namespace App\Models\Dra;

use Illuminate\Database\Eloquent\Model;

class RoutePermission extends Model
{
    protected $table = 'route_permissions';
    protected $fillable = [
        'route_name',
        'permission_code',
    ];
    public $timestamps = false;

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
    }
}
