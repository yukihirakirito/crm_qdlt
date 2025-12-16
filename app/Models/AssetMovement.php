<?php
namespace App\Models;

use App\Models\Fu\Room;
use App\Models\Asset;
use Illuminate\Database\Eloquent\Model;

class AssetMovement extends Model
{
    protected $fillable = [
        'asset_id','from_room_id','to_room_id','moved_by','moved_at','note', 'asset_log_id'
    ];

    protected $dates = ['moved_at'];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function fromRoom()
    {
        return $this->belongsTo(Room::class, 'from_room_id');
    }

    public function toRoom()
    {
        return $this->belongsTo(Room::class, 'to_room_id');
    }

    public function mover()
    {
        return $this->belongsTo(\App\Models\User::class, 'moved_by');
    }
}
