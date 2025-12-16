<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetType extends Model
{
    protected $fillable = ['name','code', 'description', 'created_at', 'updated_at'];
    public $timestamps = true;

    public function assets()
    {
        return $this->hasMany(Asset::class);
    }
}
