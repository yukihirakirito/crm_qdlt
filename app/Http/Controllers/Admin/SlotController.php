<?php

namespace App\Http\Controllers\Admin;

use App\Models\Fu\Slot;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SlotController extends Controller
{
    public function all(Request $request)
    {
        $slots = Slot::get();
        return $this->res('success','Get data success', $slots);
    }
}
