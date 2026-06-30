<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('worker_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('bio')->nullable();
            $table->string('location')->nullable();
            $table->enum('work_category', [
                'artisan', 'domestic', 'boda_boda', 'retail',
                'construction', 'food_vendor', 'other'
            ]);
            $table->json('skills')->nullable();
            $table->string('id_number')->nullable();
            $table->string('avatar')->nullable();
            $table->decimal('trust_score', 5, 2)->default(0.00);
            $table->integer('jobs_completed')->default(0);
            $table->string('passport_token')->unique()->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('worker_profiles');
    }
};