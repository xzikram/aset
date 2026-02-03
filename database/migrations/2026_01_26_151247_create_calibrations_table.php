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
        Schema::create('calibrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained()->onDelete('cascade');

            // Calibration schedule
            $table->date('calibration_date');
            $table->date('next_calibration_date')->nullable();
            $table->integer('calibration_interval_months')->default(12); // How often to calibrate

            // Calibration details
            $table->string('certificate_number')->nullable();
            $table->string('calibrated_by')->nullable(); // External company/person
            $table->text('description')->nullable();
            $table->text('result')->nullable();
            $table->decimal('cost', 15, 2)->nullable();

            // Status
            $table->enum('status', ['valid', 'due_soon', 'overdue', 'failed'])->default('valid');

            // Certificate document
            $table->string('certificate_path')->nullable();

            $table->foreignId('recorded_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->index('status');
            $table->index('calibration_date');
            $table->index('next_calibration_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calibrations');
    }
};
