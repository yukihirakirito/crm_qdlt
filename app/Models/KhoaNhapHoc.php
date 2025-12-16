<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KhoaNhapHoc extends Model
{
    protected $table = 'khoa_nhap_hoc';
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
    }
}
