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
        Schema::table('physics_modules', function (Blueprint $table) {
            $table->text('cp')->nullable()->after('summary');
            $table->text('tp')->nullable()->after('cp');
            $table->json('pretest_questions')->nullable()->after('tp');
            $table->json('posttest_questions')->nullable()->after('pretest_questions');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('physics_modules', function (Blueprint $table) {
            $table->dropColumn(['cp', 'tp', 'pretest_questions', 'posttest_questions']);
        });
    }
};
