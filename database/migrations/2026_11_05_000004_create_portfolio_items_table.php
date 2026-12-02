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
        Schema::create('portfolio_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')
                ->constrained('services')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('title', 160);
            $table->string('slug', 180)->unique();
            $table->string('device_name', 120);
            $table->string('device_type', 30); // Laptop, Komputer
            $table->text('problem_summary');
            $table->text('solution_summary');
            $table->text('technician_note')->nullable();
            $table->string('completion_duration', 80)->nullable();
            $table->date('completed_at');
            $table->string('image_path', 255)->nullable();
            $table->boolean('is_featured')->default(true);
            $table->timestamps();

            $table->index(['service_id', 'is_featured']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portfolio_items');
    }
};

