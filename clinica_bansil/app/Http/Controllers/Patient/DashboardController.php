<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the patient dashboard with active and past appointments.
     */
    public function index()
    {
        $user = Auth::user();

        // 1. HISTORY LOGIC: Fetch completed, cancelled, or missed appointments.
        $history = Appointment::where('user_id', $user->id)
            ->whereIn('status', ['completed', 'no-show', 'cancelled']) 
            ->orderBy('created_at', 'desc')
            ->get();

        // 2. ACTIVE/UPCOMING LOGIC: 
        // We include 'checked-in' and 'called' so the patient can still see 
        // their status and queue number on the dashboard during their visit.
        $upcoming = Appointment::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'checked-in', 'called'])
            ->orderBy('appointment_date', 'asc')
            ->orderBy('appointment_time', 'asc')
            ->get();

        // 3. Pass the data to the view
        return view('dashboard', compact('history', 'upcoming'));
    }
}