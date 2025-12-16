<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubjectTransferDetail extends Model
{
    protected $table = 'subject_transfer_details';
    protected $fillable = ['subject_name','subject_code','skill_code','subject_transfer_id'];
    
}
