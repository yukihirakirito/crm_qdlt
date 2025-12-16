<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TranscriptDetail extends Model
{
    /**
     * type - 0: bình thường, 1: miễn giảm, 2:thay thế, 3: môn thực tập, 4: môn tương đương
     * status - 0: chưa đạt, 1: đạt, -1: trượt điểm danh
     */
    protected $table = 'transcript_details';
    public $timestamps = true;

    public function __construct(array $attributes = [])
    {
        
        parent::__construct($attributes);
    }

    public function transcript()
    {
        return $this->belongsTo('App\Models\Transcript', 'transcript_id', 'id');
    }
}
