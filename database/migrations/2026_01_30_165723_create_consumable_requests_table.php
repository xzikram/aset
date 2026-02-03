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
        Schema::create('consumable_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users'); // Requester
            $table->foreignId('department_id')->constrained('departments');
            $table->enum('status', ['requested', 'approved', 'rejected', 'issued'])->default('requested');

            $table->text('request_notes')->nullable();

            // Approval
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->dateTime('approved_at')->nullable();
            $table->text('approval_notes')->nullable();

            // Issuance
            $table->foreignId('issued_by')->nullable()->constrained('users');
            $table->dateTime('issued_at')->nullable();

            $table->timestamps();

            $table->index('status');
        });

        Schema::create('consumable_request_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consumable_request_id')->constrained('consumable_requests')->onDelete('cascade');
            $table->foreignId('consumable_item_id')->constrained('consumable_items')->onDelete('cascade');
            $table->integer('quantity_requested');
            $table->integer('quantity_issued')->nullable(); // In case partial or changed
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consumable_request_items');
        Schema::dropIfExists('consumable_requests');
    }
};
