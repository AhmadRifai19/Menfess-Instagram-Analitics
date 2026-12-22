<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('analyses', function (Blueprint $table) {
            $table->id();
            $table->string('dataset_name');
            $table->string('dataset_path');
            $table->json('result')->nullable();

            // Ringkasan dari hasil
            $table->unsignedBigInteger('total_posts')->default(0);
            $table->unsignedBigInteger('total_comments')->default(0);
            $table->unsignedBigInteger('total_likes')->default(0);
            $table->unsignedBigInteger('spam_count')->default(0);
            $table->decimal('engagement_rate', 8, 2)->default(0);
            $table->unsignedBigInteger('execution_time_ms')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analyses');
    }
};
