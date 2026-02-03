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
        Schema::table('asset_movements', function (Blueprint $table) {
            $table->string('movement_type')->default('permanent')->after('to_location_id'); // temporary, permanent
            $table->foreignId('requested_by')->nullable()->constrained('users')->onDelete('set null')->after('moved_by');
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null')->after('requested_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asset_movements', function (Blueprint $table) {
            $table->dropForeign(['requested_by']);
            $table->dropForeign(['approved_by']);
            $table->dropColumn(['movement_type', 'requested_by', 'approved_by']);
        });
    }
};
