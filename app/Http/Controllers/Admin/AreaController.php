<?php

namespace App\Http\Controllers\Admin;

use App\Models\Fu\Area;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AreaController extends Controller
{
    public function all(Request $request)
    {
        $area = Area::get();
        return $this->res('success', 'Get data success', $area);
    }
}
