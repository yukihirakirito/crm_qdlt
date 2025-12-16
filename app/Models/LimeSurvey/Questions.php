<?php

namespace App\Models\LimeSurvey;

use Illuminate\Database\Eloquent\Model;

class Questions extends Model
{
    protected $table = 'questions';
    
    public $timestamps = false;
    protected $fillable = ['qid', 'parent_qid', 'sid', 'gid', 'type', 'title', 'preg', 'other', 'mandatory', 'encrypted', 'question_order', 'scale_id', 'same_default', 'relevance', 'question_theme_name', 'modulename', 'same_script'];
}