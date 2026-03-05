<?php

namespace App\Events;

use App\Models\Appointment;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;


class PatientJoinedQueue implements \Illuminate\Contracts\Broadcasting\ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $appointment;

    /**
     * Ipinapasa ang Appointment model instance.
     */
    public function __construct(Appointment $appointment)
    {
        $this->appointment = $appointment;
    }

    /**
     * Dapat tugma ito sa: .channel('clerk-monitoring') sa JavaScript.
     */
    public function broadcastOn()
    {
        return new Channel('clerk-monitoring');
    }

    /**
     * Dapat tugma ito sa: .listen('.patient.booked') sa JavaScript.
     * Tandaan: Ang dot (.) sa listen() ay nangangailangan ng broadcastAs.
     */
    public function broadcastAs()
    {
        return 'patient.booked';
    }

    /**
     * Dito natin ise-set kung anong specific data lang ang ipapadala sa Clerk.
     * Mas safe ito kaysa ipadala ang buong model.
     */
    public function broadcastWith()
    {
        return [
            'appointment' => [
                'id'               => $this->appointment->id,
                'patient_name'     => $this->appointment->patient_name,
                'patient_email'    => $this->appointment->patient_email,
                'department'       => $this->appointment->department,
                'doctor_name'      => $this->appointment->doctor_name,
                'appointment_date' => $this->appointment->appointment_date,
                'appointment_time' => $this->appointment->appointment_time,
                'status'           => $this->appointment->status,
            ]
        ];
    }
}