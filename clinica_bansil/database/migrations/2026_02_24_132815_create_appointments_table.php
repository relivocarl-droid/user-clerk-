<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            
            // Link sa Patient Account (Nullable para sa Walk-ins)
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            
            // --- KONEKSYON FIELDS ---
            // 'doctor_id' ang gagamitin natin pang-filter sa Clerk Sidebar
            $table->string('doctor_id'); 
            $table->string('doctor_name'); 
            $table->string('department');
            
            // --- QUEUE LOGIC ---
            $table->date('appointment_date');
            $table->string('appointment_time');
            $table->integer('queue_number'); // Dito natin ibabase ang pagiging sunod-sunod
            
            // --- PATIENT INFO ---
            $table->string('patient_name');
            $table->string('patient_email')->nullable(); 
            $table->string('patient_phone')->nullable(); 
            $table->string('purpose')->default('Consultation');
            $table->text('notes')->nullable();
            
            // --- STATUS FLOW ---
            // waiting -> checked_in -> in_progress -> completed
            $table->string('status')->default('waiting'); 
            $table->boolean('is_walk_in')->default(false);

            // --- SESSION DATA ---
            // Dito mapupunta ang Diagnosis at Medicine na itatype ni Clerk
            $table->text('diagnosis')->nullable();
            $table->text('medicine')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};