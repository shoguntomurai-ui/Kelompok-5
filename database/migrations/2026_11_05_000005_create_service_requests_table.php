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
        Schema::create('service_requests', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 30)->unique();
            $table->foreignId('service_id')
                ->constrained('services')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('customer_name', 120);
            $table->string('customer_whatsapp', 30);
            $table->string('customer_email', 150)->nullable();
            $table->string('device_type', 30); // Laptop, Komputer
            $table->string('device_brand', 80);
            $table->string('device_model', 120);
            $table->text('problem_description');
            $table->date('preferred_date')->nullable();
            $table->string('status', 30)->default('Pending'); // Pending, Confirmed, In Progress, Completed, Cancelled
            $table->text('admin_notes')->nullable();
            $table->decimal('estimated_cost', 12, 2)->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('service_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_requests');
    }
};

