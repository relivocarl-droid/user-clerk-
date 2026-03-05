<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\User; 
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function index()
    {
        // Fetches history for the list
        $appointments = Appointment::where('user_id', Auth::id())
                                   ->orderBy('created_at', 'desc')
                                   ->get();

        // Fetches the active ticket for the "Check Queue Status" card
        $appointment = Appointment::where('user_id', Auth::id())
                                   ->whereIn('status', ['pending', 'checked-in', 'called'])
                                   ->latest()
                                   ->first();

        $patientsAhead = 0;

        if ($appointment) {
            $patientsAhead = Appointment::where('status', 'pending')
                                        ->whereDate('appointment_date', $appointment->appointment_date)
                                        ->where('created_at', '<', $appointment->created_at)
                                        ->count();
        }

        return view('appointments.index', compact('appointments', 'appointment', 'patientsAhead'));
    }

    public function stepOne()
    {
        return view('appointments.step-one');
    }

    public function stepTwo(Request $request)
    {
        // Support both GET (from URL) and POST (from form)
        $selectedDepartment = $request->input('department') ?? $request->query('department');
        
        $doctors = User::where('role', 'doctor')
                       ->where('specialization', $selectedDepartment)
                       ->get();

        return view('appointments.step-two', compact('doctors', 'selectedDepartment'));
    }

    public function stepThree(Request $request)
    {
        $selectedDepartment = $request->input('department') ?? $request->query('department');
        $doctorId = $request->input('doctor') ?? $request->query('doctor');
        $selectedDoctor = User::find($doctorId);

        return view('appointments.step-three', compact('selectedDoctor', 'selectedDepartment'));
    }

    public function stepFour(Request $request)
    {
        $doctorId = $request->input('doctor') ?? $request->query('doctor');
        $selectedDoctor = User::find($doctorId);

        return view('appointments.step-four', [
            'selectedDepartment' => $request->input('department') ?? $request->query('department'),
            'selectedDoctor'     => $selectedDoctor,
            'selected_date'      => $request->input('selected_date') ?? $request->query('selected_date'),
            'selected_time'      => $request->input('selected_time') ?? $request->query('selected_time'),
        ]);
    }

    public function stepFive(Request $request)
    {
        // Capture all data from Step 4 Form
        $selectedDepartment = $request->input('department');
        $selected_date      = $request->input('selected_date');
        $selected_time      = $request->input('selected_time');
        $patient_name       = $request->input('patient_name');
        $patient_phone      = $request->input('patient_phone');
        $patient_email      = $request->input('patient_email');
        $notes              = $request->input('notes');

        // DOCTOR FIX: Extract ID if it's wrapped in JSON
        $doctorData = $request->input('doctor');
        if (is_string($doctorData) && str_contains($doctorData, '{')) {
            $decoded = json_decode($doctorData);
            $doctorId = $decoded->id;
        } else {
            $doctorId = $doctorData;
        }

        $selectedDoctor = User::find($doctorId);

        return view('appointments.step-five', compact(
            'selectedDepartment',
            'selectedDoctor',
            'selected_date',
            'selected_time',
            'patient_name',
            'patient_phone',
            'patient_email',
            'notes'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'doctor_id'        => 'required|exists:users,id',
            'department'       => 'required|string',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required|string',
            'patient_name'     => 'required|string|max:255',
            'patient_phone'    => 'required|string|max:20',
            'patient_email'    => 'required|email',
            'notes'            => 'nullable|string',
        ]);

        // Calculate queue number for the specific day
        $lastNumber = Appointment::whereDate('appointment_date', $request->appointment_date)
                                   ->max('queue_number') ?? 0;

        $doctorUser = User::find($request->doctor_id);

        $appointment = Appointment::create([
            'user_id'          => Auth::id(), //
            'queue_number'     => $lastNumber + 1,
            'doctor_id'        => $request->doctor_id, 
            'doctor_name'      => $doctorUser ? $doctorUser->name : 'Specialist', 
            'department'       => $request->department, 
            'appointment_date' => $request->appointment_date,
            'appointment_time' => Carbon::parse($request->appointment_time)->format('H:i'), 
            'patient_name'     => $request->patient_name,
            'patient_email'    => $request->patient_email,
            'patient_phone'    => $request->patient_phone,
            'notes'            => $request->notes,
            'status'           => 'pending', 
            'is_walk_in'       => false,
            'purpose'          => $request->notes ?? 'Consultation' 
        ]);

        // Redirect back to "My Appointments" with the new queue #
        return redirect()->route('appointments.index')->with('success', 'Appointment booked! Your Queue is #' . $appointment->queue_number);
    }
}