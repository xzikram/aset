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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Notification content
            $table->string('title');
            $table->text('message');
            $table->enum('type', [
                'calibration_due',
                'maintenance_due',
                'warranty_expiring',
                'borrowing_overdue',
                'borrowing_approved',
                'borrowing_rejected',
                'stock_opname',
                'system',
                'other'
            ])->default('other');

            // Related model
            $table->string('notifiable_type')->nullable();
            $table->unsignedBigInteger('notifiable_id')->nullable();

            // Status
            $table->boolean('is_read')->default(false);
            $table->dateTime('read_at')->nullable();

            // Action link
            $table->string('action_url')->nullable();

            $table->timestamps();

            $table->index('type');
            $table->index('is_read');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
