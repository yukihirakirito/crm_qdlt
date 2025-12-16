<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetLog extends Model
{
    protected $table = 'asset_logs';
    protected $fillable = [
        'asset_id','action','user_id','changes','original','ip','user_agent','note'
    ];

    protected $casts = [
        'changes' => 'array',
        'original' => 'array',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class)->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class)->select('id', 'user_login', 'user_givenname', 'user_middlename', 'user_surname');
    }

    public function logMovement()
    {
        return $this->belongsTo(AssetMovement::class, 'movement_log_id');
    }
}
