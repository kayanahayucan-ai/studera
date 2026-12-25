<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('final_projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('advisor')->nullable();
            $table->enum('stage', ['idea', 'proposal', 'bab1_3', 'bab4_5', 'defense', 'completed'])->default('idea');
            $table->unsignedTinyInteger('progress')->default(0); // 0 - 100
            $table->date('next_guidance_date')->nullable();
            $table->text('references_list')->nullable();
            $table->text('revision_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('final_projects');
    }
};
