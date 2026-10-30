<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\BkStats;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('bk.dashboard', BkStats::dashboard());
    }
}
