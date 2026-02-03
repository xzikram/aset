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
        Schema::create('borrowings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained()->onDelete('cascade');
            $table->foreignId('borrower_id')->constrained('users')->onDelete('cascade');
            $table->string('borrowing_unit'); // Department/unit requesting
            $table->string('responsible_person');
            $table->text('purpose')->nullable();

            // Dates
            $table->dateTime('borrowed_at');
            $table->dateTime('expected_return_at');
            $table->dateTime('returned_at')->nullable();

            // Status
            $table->enum('status', ['pending', 'approved', 'borrowed', 'returned', 'overdue', 'cancelled'])->default('pending');

            // Approval
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->dateTime('approved_at')->nullable();
            $table->text('approval_notes')->nullable();

            // Return
            $table->foreignId('returned_to')->nullable()->constrained('users')->onDelete('set null');
            $table->text('return_notes')->nullable();
            $table->enum('return_condition', ['excellent', 'good', 'fair', 'poor', 'damaged'])->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('borrowed_at');
            $table->index('expected_return_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('borrowings');
    }
};
