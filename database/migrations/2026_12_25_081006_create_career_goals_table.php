<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('career_goals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('skill_or_goal');
            $table->string('target_role')->nullable();
            $table->unsignedTinyInteger('progress')->default(0); // 0 - 100
            $table->string('portfolio_url')->nullable();
            $table->boolean('cv_ready')->default(false);
            $table->boolean('linkedin_ready')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('career_goals');
    }
};
