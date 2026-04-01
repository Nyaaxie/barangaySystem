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
    Schema::create('residents', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); 
        $table->string('first_name');
        $table->string('last_name');
        $table->enum('gender', ['male', 'female', 'other']);
        $table->enum('voter_status', ['registered', 'not_registered'])->default('not_registered');
        $table->date('birthdate');
        $table->text('address');
        $table->string('contact_number', 11);
        $table->enum('civil_status', ['single', 'married', 'widowed', 'separated', 'annulled']);
        $table->string('occupation')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('residents');
    }
};
