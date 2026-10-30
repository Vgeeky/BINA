<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Support\BkStats;

class GuruController extends Controller
{
    public function dashboard()
    {
        return view('bk.dashboard', BkStats::dashboard());
    }
}
