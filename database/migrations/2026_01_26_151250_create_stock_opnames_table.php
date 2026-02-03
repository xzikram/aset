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
        Schema::create('stock_opnames', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // SO-2024-001
            $table->string('title');
            $table->text('description')->nullable();

            // Scope
            $table->foreignId('location_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null');

            // Dates
            $table->date('start_date');
            $table->date('end_date')->nullable();

            // Status
            $table->enum('status', ['draft', 'in_progress', 'completed', 'cancelled'])->default('draft');

            // Results summary
            $table->integer('total_assets')->default(0);
            $table->integer('matched_count')->default(0);
            $table->integer('missing_count')->default(0);
            $table->integer('extra_count')->default(0);

            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('completed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->dateTime('completed_at')->nullable();
            $table->timestamps();

            $table->index('code');
            $table->index('status');
            $table->index('start_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_opnames');
    }
};
