<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('maintenances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained()->onDelete('cascade');

            // Maintenance type
            $table->enum('type', ['scheduled', 'corrective', 'preventive', 'emergency'])->default('corrective');
            $table->boolean('is_scheduled')->default(false);

            // Schedule (for periodic maintenance)
            $table->date('scheduled_date')->nullable();
            $table->date('performed_date')->nullable();
            $table->date('next_maintenance_date')->nullable();

            // Work details
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('action_taken')->nullable();
            $table->text('findings')->nullable();
            $table->decimal('cost', 15, 2)->nullable();

            // Technician
            $table->foreignId('technician_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('external_technician')->nullable();

            // Status
            $table->enum('status', ['pending', 'in_progress', 'completed', 'follow_up_required', 'cancelled'])->default('pending');
            $table->text('result')->nullable();

            // Documents
            $table->string('document_path')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->index('status');
            $table->index('type');
            $table->index('scheduled_date');
            $table->index('next_maintenance_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenances');
    }
};
