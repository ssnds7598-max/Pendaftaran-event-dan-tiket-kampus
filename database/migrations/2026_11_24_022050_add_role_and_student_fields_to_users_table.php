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
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('student')->index()->after('password');
            $table->string('nim', 30)->nullable()->unique()->after('role');
            $table->string('faculty')->nullable()->after('nim');
            $table->string('study_program')->nullable()->after('faculty');
            $table->string('phone_number', 25)->nullable()->after('study_program');
            $table->string('avatar')->nullable()->after('phone_number');
            $table->boolean('is_verified')->default(false)->after('avatar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'nim', 'faculty', 'study_program', 'phone_number', 'avatar', 'is_verified']);
        });
    }
};
