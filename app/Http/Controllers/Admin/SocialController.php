<?php

namespace App\Http\Controllers\Admin;

use App\Repositories\Admin\SocialRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SocialController extends Controller
{
    public function __construct(SocialRepository $socialRepository)
    {
        $this->SocialRepository = $socialRepository;
    }
}
