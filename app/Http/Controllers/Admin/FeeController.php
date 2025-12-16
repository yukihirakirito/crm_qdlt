<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class FeeController extends Controller
{
    /**
     * Display fee types management page
     *
     * @return \Illuminate\View\View
     */
    public function feeTypes()
    {
        return view('admin_v1.fee.fee_types.index');
    }
}
