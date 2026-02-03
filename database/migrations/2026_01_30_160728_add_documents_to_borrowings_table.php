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
        Schema::table('borrowings', function (Blueprint $table) {
            $table->string('document_path')->nullable()->after('status');
            $table->string('return_document_path')->nullable()->after('document_path');
            $table->unsignedBigInteger('signer_id')->nullable()->after('approved_by'); // Admin who signed the approval
            $table->unsignedBigInteger('receiver_id')->nullable()->after('returned_to'); // Admin who signed the return receipt

            $table->foreign('signer_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('receiver_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $table->dropForeign(['signer_id']);
            $table->dropForeign(['receiver_id']);
            $table->dropColumn(['document_path', 'return_document_path', 'signer_id', 'receiver_id']);
        });
    }
};
