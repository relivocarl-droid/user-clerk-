<?php

namespace App\Http\Controllers\Clerk;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\User; 
use Illuminate\Http\Request;

class ClerkController extends Controller
{
    /**
     * Display the Clerk Dashboard with the live queue.
     */
    public function index()
    {
        // 1. Kunin ang lahat ng doctors at midwives
        $doctors = User::whereIn('role', ['doctor', 'midwife'])->get();

        // 2. Kunin ang mga active appointments ngayong araw
        $appointments = Appointment::whereIn('status', ['pending', 'checked-in', 'ready', 'in_progress'])
            ->whereDate('appointment_date', now()->toDateString())
            ->orderBy('appointment_time', 'asc')
            ->get();

        // 3. I-map ang doctors at isama na ang kanilang mga pasyente para sa initial load
        $doctors_data = $doctors->map(function($doc) use ($appointments) {
            // Kunin ang mga pasyente para sa doctor na ito partikular
            $doctorPatients = $appointments->where('doctor_id', $doc->id)->map(function($appt) {
                return [
                    'name'   => $appt->patient_name,
                    'time'   => $appt->appointment_time,
                    'status' => ucfirst($appt->status)
                ];
            })->values();

            return [
                'id'        => $doc->id, // Ito ang magtutugma sa ID 38 (Cagalaban)
                'name'      => $doc->name,
                'specialty' => $doc->specialization ?? 'Specialist',
                'stats'     => [
                    'total'   => $doctorPatients->count(),
                    'pending' => $doctorPatients->where('status', 'Pending')->count(),
                    'checked' => $doctorPatients->where('status', 'Checked-in')->count(),
                    'walkin'  => $appointments->where('doctor_id', $doc->id)->where('is_walk_in', true)->count(),
                ],
                'patients'  => $doctorPatients
            ];
        });

        // 4. I-pass sa view (Siguraduhin na 'clerk.dashboard' ang file path mo)
        return view('clerk.dashboard', compact('appointments', 'doctors_data'));
    }

    /**
     * Check-in the patient
     */
    public function checkIn($id) {
        $appointment = Appointment::findOrFail($id);
        $appointment->update(['status' => 'checked-in']); 
        return back()->with('success', 'Patient ' . $appointment->patient_name . ' checked in!');
    }

    /**
     * Start the medical session
     */
    public function startSession($id) {
        Appointment::findOrFail($id)->update(['status' => 'in_progress']);
        return back()->with('success', 'Session started!');
    }

    /**
     * Mark the appointment as finished
     */
    public function completeSession($id) {
        Appointment::findOrFail($id)->update(['status' => 'completed']);
        return back()->with('success', 'Appointment completed!');
    }
}