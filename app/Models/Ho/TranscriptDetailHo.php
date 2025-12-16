<?php

namespace App\Models\Ho;

use Illuminate\Database\Eloquent\Model;

class TranscriptDetailHo extends Model
{
    /**
     * type - 0: bình thường, 1: miễn giảm, 2:thay thế, 3: môn thực tập, 4: môn tương đương
     * status - 0: chưa đạt, 1: đạt, -1: trượt điểm danh
     */
    protected $table = 'transcript_details';
    public $timestamps = true;
    
    protected $fillable = [
        'transcript_id',
        'subject_code',
        'subject_name',
        'subject_id',
        'skill_code',
        'type',
        'status',
        'num_of_credit',
        'period_subject_id',
        'ki_thu',
        'created_at',
        'updated_at',
    ];

    public function transcript()
    {
        return $this->belongsTo('App\Models\Ho\TranscriptHo', 'transcript_id', 'id');
    }
}
