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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_category_id')
                ->constrained('service_categories')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('name', 150);
            $table->string('slug', 170)->unique();
            $table->string('short_description', 255);
            $table->text('description');
            $table->string('device_type', 30)->default('Semua'); // Laptop, Komputer, Semua
            $table->decimal('estimated_price_min', 12, 2)->default(0);
            $table->decimal('estimated_price_max', 12, 2)->nullable();
            $table->string('estimated_duration', 80);
            $table->string('warranty_period', 80)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->string('image_path', 255)->nullable();
            $table->timestamps();

            $table->index(['service_category_id', 'is_active']);
            $table->index('is_featured');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};

