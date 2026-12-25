<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['free', 'premium', 'admin'])->default('free')->after('password');
            $table->string('university')->nullable()->after('role');
            $table->string('major')->nullable()->after('university');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'university', 'major']);
        });
    }
};
