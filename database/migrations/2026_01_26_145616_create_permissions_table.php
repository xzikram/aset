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
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // View Assets, Create Assets, etc.
            $table->string('slug')->unique(); // view-assets, create-assets, etc.
            $table->string('module'); // assets, borrowing, maintenance, etc.
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index('slug');
            $table->index('module');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};
