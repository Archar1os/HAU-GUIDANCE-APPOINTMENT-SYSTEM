<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // FR-08: Assignment history
        Schema::create('counselor_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('counselor_user_id')->constrained('users')->cascadeOnDelete();
            $table->string('department', 120);
            $table->dateTime('effective_from');
            $table->dateTime('effective_to')->nullable();
            $table->foreignId('changed_by_user_id')->constrained('users');
            $table->string('change_type', 20); // assigned, reassigned, removed
            $table->text('reason')->nullable();
            $table->timestamps();
        });

        // FR-19: Audit events
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('event_type', 80); // login, assignment_change, cs_generated, case_access
            $table->string('model_type', 80)->nullable();
            $table->unsignedBigInteger('model_id')->nullable();
            $table->text('description');
            $table->json('metadata')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            $table->index(['event_type', 'created_at']);
        });

        // FR-16: Follow-ups
        Schema::create('follow_ups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_record_id')->constrained('case_records')->cascadeOnDelete();
            $table->foreignId('student_user_id')->constrained('users');
            $table->foreignId('counselor_user_id')->constrained('users');
            $table->dateTime('scheduled_at');
            $table->text('reason');
            $table->string('status', 20)->default('Scheduled'); // Scheduled, Completed, Missed, Cancelled
            $table->dateTime('completed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // FR-15: Notification log
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recipient_user_id')->constrained('users');
            $table->string('channel', 20); // email, sms, teams
            $table->string('event_type', 80);
            $table->string('subject')->nullable();
            $table->text('body');
            $table->string('related_model_type', 80)->nullable();
            $table->unsignedBigInteger('related_model_id')->nullable();
            $table->string('status', 20)->default('Queued'); // Queued, Sent, Failed
            $table->timestamps();
            $table->index(['channel', 'status']);
        });

        Schema::create('notification_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('notification_id')->constrained('notifications')->cascadeOnDelete();
            $table->string('status', 20);
            $table->string('error_code', 100)->nullable();
            $table->text('provider_response')->nullable();
            $table->dateTime('attempted_at');
            $table->timestamps();
        });

        // FR-17: Feedback
        Schema::create('feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained('appointments')->cascadeOnDelete();
            $table->foreignId('student_user_id')->constrained('users');
            $table->tinyInteger('rating'); // 1-5
            $table->text('comments')->nullable();
            $table->dateTime('submitted_at');
            $table->timestamps();
        });

        // FR-11: Case Summary files
        Schema::create('case_summary_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_record_id')->constrained('case_records')->cascadeOnDelete();
            $table->string('file_path', 500);
            $table->foreignId('generated_by_user_id')->constrained('users');
            $table->string('recipient_email')->nullable();
            $table->dateTime('sent_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('case_summary_files');
        Schema::dropIfExists('feedback');
        Schema::dropIfExists('notification_attempts');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('follow_ups');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('counselor_assignments');
    }
};