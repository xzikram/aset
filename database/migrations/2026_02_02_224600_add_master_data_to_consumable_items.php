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
        Schema::table('consumable_items', function (Blueprint $table) {
            // Add foreign keys for master data
            $table->foreignId('category_id')->nullable()->after('code')->constrained('categories')->nullOnDelete();
            $table->foreignId('vendor_id')->nullable()->after('category_id')->constrained('vendors')->nullOnDelete();
            $table->foreignId('unit_id')->nullable()->after('vendor_id')->constrained('units')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('consumable_items', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropForeign(['vendor_id']);
            $table->dropForeign(['unit_id']);
            $table->dropColumn(['category_id', 'vendor_id', 'unit_id']);
        });
    }
};
