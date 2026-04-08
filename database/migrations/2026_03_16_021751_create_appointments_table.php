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
            $table->foreignId('resident_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('contact_number', 11);
            $table->enum('service_type', [
            'certificate_request',
            'complaint_follow_up', 
            'business_permit',
            'medical_assistance', 
            'legal_assistance',    
            'barangay_clearance', 
            'indigency_certificate', 
            'residency_certificate', 
            'other'
        ]);
            $table->date('appointment_date');
            $table->string('time_slot');
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'approved', 'completed', 'canceled'])->default('pending');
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
