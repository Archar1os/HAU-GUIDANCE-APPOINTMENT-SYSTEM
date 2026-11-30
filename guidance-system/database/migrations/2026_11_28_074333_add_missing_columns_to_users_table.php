<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Add student_identifier if it doesn't exist
            if (!Schema::hasColumn('users', 'student_identifier')) {
                $table->string('student_identifier', 50)->nullable()->unique()->after('email');
            }
            // Just in case the others are missing too, we check for them safely
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role', 20)->default('student');
            }
            if (!Schema::hasColumn('users', 'department')) {
                $table->string('department')->nullable();
            }
            if (!Schema::hasColumn('users', 'account_status')) {
                $table->string('account_status', 20)->default('Active');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('student_identifier');
        });
    }
};