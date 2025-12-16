<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ExamsController extends Controller
{
    public function test()
    {
        return view(env('THEME_ADMIN') . '.exams.test');
    }

    public function re_test()
    {
        return view(env('THEME_ADMIN') . '.exams.re_test');
    }

    public function grades()
    {
        return view(env('THEME_ADMIN') . '.exams.grades');
    }
}
