<?php

namespace App\Events;

use App\Models\Appointment;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast; // Importante ito para sa real-time
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PatientBooked implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $appointment;

    /**
     * Create a new event instance.
     * Ipinapasa natin ang appointment model dito.
     */
    public function __construct($appointment)
    {
        $this->appointment = $appointment;
    }

    /**
     * Get the channels the event should broadcast on.
     * Gagamit tayo ng public channel na 'clinic-appointments'
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('clinic-appointments'),
        ];
    }

    /**
     * Pangalan ng event na pakikinggan sa Javascript (Echo)
     */
    public function broadcastAs()
    {
        return 'PatientBooked';
    }
}