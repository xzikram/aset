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
        Schema::create('consumable_stock_holdings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consumable_item_id')->constrained()->onDelete('cascade');
            $table->foreignId('department_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->integer('quantity')->default(0);
            $table->boolean('is_logistics')->default(false);
            $table->timestamps();

            $table->unique(['consumable_item_id', 'department_id', 'user_id'], 'csh_unique_holding');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consumable_stock_holdings');
    }
};
