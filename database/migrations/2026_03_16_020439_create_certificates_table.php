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
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resident_id')->constrained('residents')->cascadeOnDelete();
            $table->enum('certificate_type', ['birth_certificate', 'marriage_certificate', 'death_certificate','barangay_clearance', 'certificate_of_residency', 'certificate_of_indigency', 'other']);
            $table->string('purpose');
            $table->date('date_issued')->nullable();
            $table->string('issued_by')->nullable();
            $table->enum('status', ['pending', 'approved', 'released', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
