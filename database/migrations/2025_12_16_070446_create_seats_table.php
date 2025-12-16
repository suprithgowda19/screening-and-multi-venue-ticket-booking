<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seat_layout_id')->constrained()->cascadeOnDelete();
            $table->string('row_label', 5);
            $table->unsignedInteger('seat_number');
            $table->string('label');                 // A1, A2...
            $table->enum('type', ['normal', 'premium'])->default('normal');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();

            $table->unique(['seat_layout_id', 'row_label', 'seat_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seats');
    }
};
