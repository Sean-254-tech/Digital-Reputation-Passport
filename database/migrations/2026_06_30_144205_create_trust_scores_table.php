<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('trust_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('worker_id')
                ->constrained('worker_profiles')->cascadeOnDelete();
            $table->decimal('score', 5, 2)->default(0);
            $table->json('components');
            $table->integer('review_count')->default(0);
            $table->decimal('avg_rating', 3, 2)->default(0);
            $table->integer('endorsement_count')->default(0);
            $table->integer('credential_count')->default(0);
            $table->timestamp('calculated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trust_scores');
    }
};