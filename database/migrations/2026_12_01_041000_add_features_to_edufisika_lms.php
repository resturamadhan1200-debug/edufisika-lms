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
        // 1. Add phet_url to physics_modules
        Schema::table('physics_modules', function (Blueprint $table) {
            if (!Schema::hasColumn('physics_modules', 'phet_url')) {
                $table->string('phet_url', 500)->nullable()->after('video_url');
            }
        });

        // 2. Create student_consultations table
        if (!Schema::hasTable('student_consultations')) {
            Schema::create('student_consultations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('student_name');
                $table->foreignId('module_id')->nullable()->constrained('physics_modules')->nullOnDelete();
                $table->string('topic')->default('Fisika Umum');
                $table->text('question_text');
                $table->string('image_path', 500)->nullable();
                $table->text('teacher_answer')->nullable();
                $table->foreignId('answered_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('status', 20)->default('pending'); // 'pending', 'answered'
                $table->timestamp('answered_at')->nullable();
                $table->timestamps();
            });
        }

        // 3. Create live_sessions table
        if (!Schema::hasTable('live_sessions')) {
            Schema::create('live_sessions', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('topic');
                $table->string('meet_url', 500)->nullable();
                $table->string('session_time')->default('16:00 - 17:30 WIB');
                $table->integer('duration_minutes')->default(90);
                $table->string('attendance_code', 10)->nullable();
                $table->boolean('is_active')->default(false);
                $table->json('attendees')->nullable(); // [{"user_id": 1, "name": "Budi", "checked_in_at": "..."}]
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('live_sessions');
        Schema::dropIfExists('student_consultations');
        Schema::table('physics_modules', function (Blueprint $table) {
            if (Schema::hasColumn('physics_modules', 'phet_url')) {
                $table->dropColumn('phet_url');
            }
        });
    }
};
