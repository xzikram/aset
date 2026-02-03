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
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "Piece", "Box", "Ream"
            $table->string('abbreviation'); // e.g., "pcs", "box", "ream"
            $table->string('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Seed some common units
        \DB::table('units')->insert([
            ['name' => 'Piece', 'abbreviation' => 'pcs', 'description' => 'Individual unit', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Box', 'abbreviation' => 'box', 'description' => 'Box container', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Pack', 'abbreviation' => 'pack', 'description' => 'Packaged bundle', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Ream', 'abbreviation' => 'ream', 'description' => '500 sheets of paper', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Bottle', 'abbreviation' => 'btl', 'description' => 'Bottle container', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Roll', 'abbreviation' => 'roll', 'description' => 'Roll of material', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Set', 'abbreviation' => 'set', 'description' => 'Complete set', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Pair', 'abbreviation' => 'pair', 'description' => 'Two items', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Liter', 'abbreviation' => 'L', 'description' => 'Volume measurement', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Kilogram', 'abbreviation' => 'kg', 'description' => 'Weight measurement', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
