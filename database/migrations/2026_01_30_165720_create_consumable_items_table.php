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
        Schema::create('consumable_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('category')->nullable(); // Ink, ATK, etc.
            $table->string('unit_of_measure')->default('pcs'); // pcs, box, pack, etc.
            $table->integer('current_stock')->default(0);
            $table->integer('min_stock_level')->default(5);
            $table->foreignId('location_id')->nullable()->constrained('locations')->onDelete('set null');
            $table->string('storage_location')->nullable(); // Specific shelf/bin
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('category');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consumable_items');
    }
};
