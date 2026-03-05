<?php

namespace App\Http\Controllers\Clerk;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Fetch ALL pending appointments
        // Adding 'doctor' to the with() so names show up instead of 'Not Assigned'
        $queue = Appointment::with(['user', 'doctor'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'asc') 
            ->get();

        // 2. Fetch all doctors for the side filter and dropdown
        $doctors = User::where('role', 'doctor')->get();

        // 3. Update the stats cards
        $totalToday = Appointment::whereDate('created_at', today())->count();
        $pending = $queue->count();
        $checkedIn = Appointment::where('status', 'checked-in')->count();
        $called = Appointment::where('status', 'called')->count();

        return view('clerk_dashboard', compact(
            'queue', 
            'doctors', 
            'totalToday', 
            'pending', 
            'checkedIn', 
            'called'
        ));
    }

    public function store(Request $request)
    {
        // Logic for registering a walk-in patient
        $request->validate([
            'patient_name' => 'required|string',
            'doctor_id' => 'required|exists:users,id',
        ]);

        // Get the next queue number for today
        $nextQueue = Appointment::whereDate('created_at', today())->count() + 1;

        Appointment::create([
            'user_id' => auth()->id(), // Clerk ID
            'patient_name' => $request->patient_name,
            'doctor_id' => $request->doctor_id,
            'status' => 'pending',
            'type' => 'walk-in',
            'queue_number' => $nextQueue
        ]);

        return redirect()->back()->with('success', 'Walk-in registered!');
    }

    public function checkin($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->update(['status' => 'checked-in']);
        return redirect()->back();
    }
}