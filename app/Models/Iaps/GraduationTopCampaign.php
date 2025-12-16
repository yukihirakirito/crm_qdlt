<?php

namespace App\Models\Iaps;

// use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class GraduationTopCampaign extends Model
{
    // use HasFactory;
    protected $table = 'graduation_top_campaign';
    
    protected $fillable = [
        'id',
        'graduation_top_id',
        'campaign_id',
        'created_at',
        'updated_at'
    ];
}
