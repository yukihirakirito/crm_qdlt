<?php

namespace App\Models\Ho;

use Illuminate\Database\Eloquent\Model;

class TranscriptHo extends Model
{
    protected $table = 'transcripts';
    public $timestamps = true;
    protected $fillable = [
        'campaign_id',
        'user_login',
        'user_code',
        'curriculum_id',
        'version',
        'study_status',
        'created_at','updated_at'
    ];
    
    

    public function details()
    {
        return $this->hasMany('App\Models\Ho\TranscriptDetailHp');
    }

    public function totalLearned() {
        return $this->hasMany(TranscriptDetailHo::class)->where('transcript_details.status', 1);
    }
}
