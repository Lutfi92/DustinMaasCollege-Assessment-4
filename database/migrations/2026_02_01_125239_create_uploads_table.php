<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('uploads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->uuid('uuid')->unique(); // Non-enumerable identifier for routes
            $table->string('file_path'); // Private storage path
            $table->string('original_name');
            $table->string('mime_type'); // Verified MIME type
            $table->integer('file_size'); // Size in bytes
            $table->timestamps();

            // Performance indexes
            $table->index(['user_id', 'created_at']);
            $table->index('uuid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('uploads');
    }
};
