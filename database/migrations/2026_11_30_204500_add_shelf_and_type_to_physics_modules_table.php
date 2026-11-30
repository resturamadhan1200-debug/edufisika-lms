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
            $table->string('shelf')->default('elektrostatis')->after('slug');
            $table->string('type')->default('coulomb')->after('shelf');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('physics_modules', function (Blueprint $table) {
            $table->dropColumn(['shelf', 'type']);
        });
    }
};
