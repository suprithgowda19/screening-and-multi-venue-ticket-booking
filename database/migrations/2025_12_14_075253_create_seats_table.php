<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('seats', function (Blueprint $table) {
            $table->id();

            $table->foreignId('screen_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('row_label', 5);      // A, B, AA if needed
            $table->unsignedInteger('seat_number');

            $table->enum('type', ['regular', 'vip', 'blocked'])
                  ->default('regular');

            $table->enum('status', ['active', 'inactive'])
                  ->default('active');

            $table->timestamps();

            // HARD CONSTRAINTS
            $table->unique(
                ['screen_id', 'row_label', 'seat_number'],
                'uniq_screen_row_seat'
            );

            $table->index('screen_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seats');
    }
};
