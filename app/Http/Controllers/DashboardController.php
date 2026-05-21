<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'totalUsers' => User::count(),
            // BUG TRAINING: Nama variabel tidak sesuai dengan yang dipakai di view dashboard.
            'totalLaporans' => Report::count(),
            'reportsToday' => Report::whereDate('report_date', today())->count(),
        ]);
    }
}
