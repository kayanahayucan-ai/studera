<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('semester_id')->constrained()->cascadeOnDelete();
            $table->string('code', 20)->nullable();
            $table->string('name');
            $table->unsignedTinyInteger('credits')->default(3); // SKS
            $table->string('lecturer')->nullable();
            $table->string('day', 20)->nullable(); // Senin, Selasa, dst.
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->string('room', 50)->nullable();
            $table->string('grade', 5)->nullable(); // A, A-, B+, dst.
            $table->timestamps();

            $table->index('semester_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
