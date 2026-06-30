<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('worker_id')->constrained('worker_profiles');
            $table->foreignId('employer_id')->constrained('employer_profiles');
            $table->tinyInteger('rating');
            $table->text('body')->nullable();
            $table->string('job_type')->nullable();
            $table->boolean('verified')->default(false);
            $table->timestamps();

            $table->unique(['worker_id', 'employer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};