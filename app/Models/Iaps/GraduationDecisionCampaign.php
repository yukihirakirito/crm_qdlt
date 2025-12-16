<?php

namespace App\Models\Iaps;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GraduationDecisionCampaign extends Model
{
    // use HasFactory;
    protected $table = 'graduation_decision_campaign';
    

    protected $fillable = [
        'id',
        'graduation_decision_id',
        'campaign_id',
        'user_login',
        'note',
        'created_at',
        'updated_at'
    ];
}
