<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('maintenances', function (Blueprint $table) {
            $table->foreignId('approving_department_id')->nullable()->constrained('departments')->nullOnDelete();
        });

        // Update enum to include 'pending_approval'
        DB::statement("ALTER TABLE maintenances MODIFY COLUMN status ENUM('pending', 'in_progress', 'completed', 'follow_up_required', 'cancelled', 'pending_approval') NOT NULL DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('maintenances', function (Blueprint $table) {
            $table->dropForeign(['approving_department_id']);
            $table->dropColumn('approving_department_id');
        });

        // Revert enum (WARNING: Data loss if pending_approval exists)
        // We will map 'pending_approval' back to 'in_progress' just in case before reverting, but for schema:
        DB::statement("ALTER TABLE maintenances MODIFY COLUMN status ENUM('pending', 'in_progress', 'completed', 'follow_up_required', 'cancelled') NOT NULL DEFAULT 'pending'");
    }
};
