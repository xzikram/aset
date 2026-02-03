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
        Schema::create('stock_opname_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_opname_id')->constrained()->onDelete('cascade');
            $table->foreignId('asset_id')->nullable()->constrained()->onDelete('set null');

            // Scanned data
            $table->string('scanned_code')->nullable(); // Barcode scanned
            $table->dateTime('scanned_at')->nullable();
            $table->foreignId('scanned_by')->nullable()->constrained('users')->onDelete('set null');

            // Result
            $table->enum('status', ['match', 'missing', 'extra', 'pending'])->default('pending');
            $table->text('notes')->nullable();

            // Location verification
            $table->foreignId('expected_location_id')->nullable()->constrained('locations')->onDelete('set null');
            $table->foreignId('actual_location_id')->nullable()->constrained('locations')->onDelete('set null');

            $table->timestamps();

            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_opname_items');
    }
};
