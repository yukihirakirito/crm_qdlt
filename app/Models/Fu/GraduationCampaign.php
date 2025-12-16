<?php

namespace App\Models\Fu;

use Illuminate\Database\Eloquent\Model;

class GraduationCampaign extends Model
{
    protected $table = 'graduation_campaign';
    protected $fillable = [
        'dropout_id',
        'decision_id',
        'khoa_nhap_hoc',
        'total',
        'term_id',
        'term_name',
        'created_by',
        'locked',
        'ordering',
        'Legal_entity',
        'training_regulations'
    ];
}
