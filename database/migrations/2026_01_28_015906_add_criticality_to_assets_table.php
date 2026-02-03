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
        if (!Schema::hasColumn('assets', 'criticality')) {
            Schema::table('assets', function (Blueprint $table) {
                $table->enum('criticality', ['high', 'medium', 'low'])->default('low')->after('status');
                $table->index('criticality');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropIndex(['criticality']);
            $table->dropColumn('criticality');
        });
    }
};
