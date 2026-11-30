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
        Schema::create('physics_modules', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->default('Mekanika'); // Mekanika, Termodinamika, Listrik Magnet, Gelombang, Fisika Modern
            $table->string('grade_level')->default('SMA'); // SMP, SMA, UTBK, OSN
            $table->text('summary')->nullable();
            $table->string('formula_highlight')->nullable(); // e.g. F = m * a
            $table->string('video_url')->nullable(); // e.g. https://www.youtube.com/watch?v=...
            $table->string('file_path')->nullable(); // PDF Module
            $table->integer('duration_minutes')->default(45);
            $table->integer('order')->default(1);
            $table->boolean('is_published')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('physics_modules');
    }
};
