<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff_screen_assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('venue_id')
                ->constrained('venues')
                ->cascadeOnDelete();

            $table->foreignId('screen_id')
                ->constrained('screens')
                ->cascadeOnDelete();

            $table->timestamps();

            /**
             * BUSINESS RULE:
             * One staff → one screen
             */
            $table->unique('user_id', 'staff_unique_user');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_screen_assignments');
    }
};
