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
        Schema::table('maintenances', function (Blueprint $table) {
            $table->foreignId('signed_off_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('signed_off_at')->nullable();
        });

        Schema::table('stock_opnames', function (Blueprint $table) {
            $table->foreignId('signed_off_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('signed_off_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('maintenances', function (Blueprint $table) {
            $table->dropForeign(['signed_off_by']);
            $table->dropColumn(['signed_off_by', 'signed_off_at']);
        });

        Schema::table('stock_opnames', function (Blueprint $table) {
            $table->dropForeign(['signed_off_by']);
            $table->dropColumn(['signed_off_by', 'signed_off_at']);
        });
    }
};
