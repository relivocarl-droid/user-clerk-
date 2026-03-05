<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Activity;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Total users
        $totalUsers = User::count();

        // Total doctors (if role column exists)
        $totalDoctors = User::where('role','doctor')->count();

        // Get latest 7 days activity
        $activities = Activity::orderBy('activity_date','asc')
            ->take(7)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalDoctors',
            'activities'
        ));
    }
}