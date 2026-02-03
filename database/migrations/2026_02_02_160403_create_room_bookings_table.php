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
        Schema::create('room_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->string('booking_code')->unique(); // Unique booking reference
            $table->string('title'); // Meeting Title
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->text('description')->nullable();

            // Status: pending, approved, rejected, cancelled, finished (auto?)
            // We can infer finished from time, so just store state.
            $table->enum('status', ['pending', 'approved', 'rejected', 'cancelled'])->default('pending');

            // Approval info
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();

            $table->timestamps();

            // Indexes for performance
            $table->index(['room_id', 'start_time', 'end_time']);
            $table->index('status');
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_bookings');
    }
};
