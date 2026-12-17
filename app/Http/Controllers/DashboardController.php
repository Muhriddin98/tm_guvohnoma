<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $userCount = User::count();

        $certificateCount = Certificate::count();

        return view('dashboard', compact('userCount', 'certificateCount'));
    }
}
