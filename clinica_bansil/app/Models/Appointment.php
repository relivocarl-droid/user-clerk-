<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'doctor_id',       
        'queue_number',    
        'patient_name', 
        'patient_email', 
        'patient_phone', 
        'doctor_name', 
        'department', 
        'status', 
        'is_walk_in', 
        'reason', 
        'notes',           
        'appointment_date', 
        'appointment_time',
        'diagnosis', 
        'medicines',
        'purpose'          
    ];

    /**
     * Relationship: An appointment belongs to a User (Patient).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: An appointment belongs to a Doctor.
     * This completes the link we just built in Doctor.php!
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }
}