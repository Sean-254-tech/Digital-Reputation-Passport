<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rating_criteria', function (Blueprint $table) {
            $table->id();
            $table->string('trade', 100)->nullable();
            $table->string('label', 150);
            $table->text('description')->nullable();
            $table->boolean('is_universal')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->timestamps();
            $table->index(['trade', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rating_criteria');
    }
};