<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TrainController extends Controller
{
    public function subject()
    {
        return view(env('THEME_ADMIN') . '.train.subject');
    }

    public function curriculum()
    {
        return view(env('THEME_ADMIN') . '.train.curriculum');
    }

    public function report()
    {
        return view(env('THEME_ADMIN') . '.train.report');
    }
}
