<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('seat_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seat_layout_id')->constrained()->cascadeOnDelete();
            $table->string('row_label', 5);          // A, B, C
            $table->enum('section', ['left', 'right']);
            $table->unsignedInteger('seat_count');
            $table->unsignedInteger('order_index');  
            $table->timestamps();

            $table->unique(['seat_layout_id', 'row_label', 'order_index']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seat_sections');
    }
};
