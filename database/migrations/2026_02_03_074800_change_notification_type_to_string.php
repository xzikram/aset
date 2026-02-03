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
        Schema::table('notifications', function (Blueprint $table) {
            // We modify the column to be a string. 
            // Note: 'change()' requires doctrine/dbal package, usually included in Laravel projects.
            // If not, we might need to use raw SQL, but let's try standard way first.
            $table->string('type', 50)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            // Reverting is tricky because we might have data that doesn't fit the old enum.
            // But for completeness, we define the old enum.
            $table->enum('type', [
                'calibration_due',
                'maintenance_due',
                'warranty_expiring',
                'borrowing_overdue',
                'borrowing_approved',
                'borrowing_rejected',
                'stock_opname',
                'system',
                'other',
                // Adding the new ones we found to prevent data loss on rollback if possible
                'security',
                'maintenance_approved',
                'info',
                'success',
                'warning'
            ])->default('other')->change();
        });
    }
};
