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
        Schema::table('consumable_requests', function (Blueprint $table) {
            $table->enum('type', ['consumption', 'borrow'])->default('consumption')->after('department_id');
            $table->date('expected_return_date')->nullable()->after('request_notes');
        });

        Schema::table('consumable_request_items', function (Blueprint $table) {
            $table->integer('quantity_returned')->default(0)->after('quantity_issued');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('consumable_requests', function (Blueprint $table) {
            $table->dropColumn(['type', 'expected_return_date']);
        });

        Schema::table('consumable_request_items', function (Blueprint $table) {
            $table->dropColumn('quantity_returned');
        });
    }
};
