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
        Schema::table('assets', function (Blueprint $table) {
            $table->enum('criticality', ['low', 'standard', 'important', 'critical'])->default('standard')->after('status');
            $table->date('disposal_date')->nullable()->after('criticality');
            $table->string('disposal_reason')->nullable()->after('disposal_date');
            $table->text('disposal_note')->nullable()->after('disposal_reason');
            $table->unsignedBigInteger('last_condition_log_id')->nullable()->after('disposal_note');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            //
        });
    }
};
