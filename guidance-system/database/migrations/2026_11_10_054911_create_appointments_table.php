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
            $table->id(); // appointment_id
            
            // Foreign Keys linking to the users table
            $table->foreignId('student_user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('counselor_user_id')->nullable()->constrained('users')->onDelete('set null');
            
            $table->string('consultation_type'); // Face-to-face or Online
            $table->dateTime('scheduled_at'); // The date and time they picked
            $table->string('status')->default('Pending'); // Pending, Confirmed, Completed, Cancelled
            $table->string('teams_meeting_url')->nullable(); // For online sessions
            $table->text('reason_for_consultation'); // Why they want to talk
            
            $table->timestamps(); // created_at and updated_at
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
