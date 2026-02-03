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
        Schema::create('consumable_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consumable_item_id')->constrained('consumable_items')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users'); // Who performed the action
            $table->enum('transaction_type', ['purchase', 'restock', 'correction', 'usage', 'issued', 'borrow', 'return']);
            $table->integer('quantity'); // Positive for add, Negative for deduct? Or absolute? Let's use signed integer.
            // Actually, let's use signed integer to represent flow intuitively.
            // 'purchase', 'restock', 'return' -> +Quantity
            // 'usage', 'issued', 'borrow' -> -Quantity

            $table->foreignId('department_id')->nullable()->constrained('departments')->onDelete('set null'); // For usage/issue
            $table->date('transaction_date');
            $table->text('notes')->nullable();
            $table->foreignId('related_request_id')->nullable(); // If linked to a request
            $table->timestamps();

            $table->index('transaction_type');
            $table->index('transaction_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consumable_transactions');
    }
};
