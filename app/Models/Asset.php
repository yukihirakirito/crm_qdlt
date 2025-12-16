<?php
namespace App\Models;

use App\Models\Fu\Room;
use App\Models\AssetType;
use App\Observers\AssetObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asset extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name','sku','asset_type_id','purchase_date','purchase_price',
        'depreciation_rate','current_value','room_id','status','note', 'status'
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'purchase_price' => 'int',
        'current_value' => 'int',
        'depreciation_rate' => 'int',
        'status' => 'string',
    ];

    protected static function booted()
    {
        static::observe(AssetObserver::class);
    }

    public function type()
    {
        return $this->belongsTo(AssetType::class, 'asset_type_id');
    }

    public function room()
    {
        return $this->belongsTo(Room::class, 'room_id');
    }

    public function movements()
    {
        return $this->hasMany(AssetMovement::class);
    }

    public function logs()
    {
        return $this->hasMany(AssetLog::class);
    }

    public function assetType()
    {
        return $this->belongsTo(AssetType::class, 'asset_type_id');
    }
}
