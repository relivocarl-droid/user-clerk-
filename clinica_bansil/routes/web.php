<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Clerk\DashboardController as ClerkDashboardController; 
use App\Models\Appointment;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {

    /**
     * SMART DASHBOARD REDIRECT
     * Sends users (Kurt, Abigael, etc.) to their specific screens.
     */
    Route::get('/dashboard', function () {
        $user = Auth::user();

        if ($user->role === 'admin') return redirect()->route('admin.dashboard');
        if ($user->role === 'doctor') return redirect()->route('doctor.dashboard');
        if ($user->role === 'clerk') return redirect()->route('clerk.dashboard');
        
        // Patient View Data
        $history = Appointment::where('user_id', $user->id)
                    ->whereIn('status', ['completed', 'no-show'])
                    ->orderBy('created_at', 'desc')
                    ->get();

        $upcoming = Appointment::where('user_id', $user->id)
                    ->where('status', 'pending')
                    ->orderBy('created_at', 'asc')
                    ->get();

        return view('dashboard', compact('history', 'upcoming'));
    })->name('dashboard');

    /**
     * CLERK ROUTES (The Logic for Kurt Paguirigan)
     */
    Route::prefix('clerk')->name('clerk.')->group(function () {
        // Main Dashboard View
        Route::get('/dashboard', [ClerkDashboardController::class, 'index'])->name('dashboard');
        
        // Walk-in Registration
        Route::post('/walkin', [ClerkDashboardController::class, 'store'])->name('appointments.walkin');
        
        // Queue Management Buttons
        Route::patch('/checkin/{id}', [ClerkDashboardController::class, 'checkin'])->name('appointments.checkin');
        Route::patch('/complete/{id}', [ClerkDashboardController::class, 'complete'])->name('appointments.complete');
        Route::patch('/start-session/{id}', [ClerkDashboardController::class, 'startSession'])->name('start_session');
        
        // Search bar logic
        Route::get('/search-patients', [ClerkDashboardController::class, 'searchPatients'])->name('search_patients');
    });

    /**
     * PATIENT/APPOINTMENT ROUTES (The 5-Step Booking Journey)
     * FIXED: Added match(['get', 'post']) to allow navigation via GET links/buttons.
     */
    Route::prefix('appointments')->name('appointments.')->group(function () {
        Route::get('/', [AppointmentController::class, 'index'])->name('index'); 
        
        // Step-by-Step Navigation
        Route::get('/create', [AppointmentController::class, 'stepOne'])->name('create'); 
        
        // These match both GET and POST to prevent 405 Method Not Allowed errors
        Route::match(['get', 'post'], '/create/step-two', [AppointmentController::class, 'stepTwo'])->name('step-two');
        Route::match(['get', 'post'], '/create/step-three', [AppointmentController::class, 'stepThree'])->name('step-three');
        Route::match(['get', 'post'], '/create/step-four', [AppointmentController::class, 'stepFour'])->name('step-four');
        Route::match(['get', 'post'], '/create/step-five', [AppointmentController::class, 'stepFive'])->name('step-five');
        
        // The Final Submission from Step 5
        Route::post('/store', [AppointmentController::class, 'store'])->name('store');
    });

    /**
     * DOCTOR & ADMIN DASHBOARDS
     */
    Route::get('/doctor/dashboard', function () {
        $completedAppointments = Appointment::where('doctor_id', auth()->id())
                                    ->where('status', 'completed')
                                    ->orderBy('updated_at', 'desc')
                                    ->get();
        return view('doctor.dashboard', ['queue' => $completedAppointments]); 
    })->name('doctor.dashboard');

    Route::get('/admin/dashboard', function () { 
        return "Admin Dashboard Page - Work in Progress"; 
    })->name('admin.dashboard');
});

/**
 * USER PROFILE SETTINGS
 */
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';