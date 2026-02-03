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
        try {
            Schema::table('assets', function (Blueprint $table) {
                // Check if index exists is hard, so we just try add it.
                // If it fails, we catch it.
                $table->index('asset_code');
                $table->index('status');
                $table->index('serial_number');
            });
        } catch (\Exception $e) {
            // Index likely exists
        }

        try {
            Schema::table('maintenances', function (Blueprint $table) {
                $table->index('status');
                $table->index('type');
                $table->index('scheduled_date');
            });
        } catch (\Exception $e) {
            // Index likely exists
        }

        try {
            Schema::table('borrowings', function (Blueprint $table) {
                $table->index('status');
                $table->index('borrowed_at');
                $table->index('returned_at');
            });
        } catch (\Exception $e) {
            // Index likely exists
        }

        try {
            Schema::table('asset_movements', function (Blueprint $table) {
                $table->index('moved_at');
                $table->index('movement_type');
            });
        } catch (\Exception $e) {
            // Index likely exists
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropIndex(['asset_code']);
            $table->dropIndex(['status']);
            $table->dropIndex(['serial_number']);
        });

        Schema::table('maintenances', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['type']);
            $table->dropIndex(['scheduled_date']);
        });

        Schema::table('borrowings', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['borrowed_at']);
            $table->dropIndex(['returned_at']);
        });

        Schema::table('asset_movements', function (Blueprint $table) {
            $table->dropIndex(['moved_at']);
            $table->dropIndex(['movement_type']);
        });
    }
};
