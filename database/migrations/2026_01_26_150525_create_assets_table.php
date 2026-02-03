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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('asset_code')->unique(); // Barcode/QR code value
            $table->string('name');
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('location_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('vendor_id')->nullable()->constrained()->onDelete('set null');

            // Asset details
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->string('serial_number')->nullable();
            $table->text('description')->nullable();
            $table->text('specifications')->nullable();

            // Purchase information
            $table->date('purchase_date')->nullable();
            $table->decimal('purchase_price', 15, 2)->nullable();
            $table->string('invoice_number')->nullable();

            // Warranty information
            $table->date('warranty_start')->nullable();
            $table->date('warranty_end')->nullable();

            // Asset status
            $table->enum('status', [
                'active',
                'borrowed',
                'maintenance',
                'calibration',
                'quarantine',
                'retired'
            ])->default('active');

            $table->enum('condition', [
                'excellent',
                'good',
                'fair',
                'poor',
                'damaged'
            ])->default('good');

            // Additional fields
            $table->string('barcode_image')->nullable(); // Path to generated barcode image
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();

            // Indexes for performance
            $table->index('asset_code');
            $table->index('serial_number');
            $table->index('status');
            $table->index('condition');
            $table->index('purchase_date');
            $table->index('warranty_end');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
