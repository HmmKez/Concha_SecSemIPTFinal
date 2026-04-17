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
            $table->enum('role', ['admin', 'client', 'freelancer'])->default('freelancer')->after('email');
            $table->text('bio')->nullable()->after('role');
            $table->string('skills')->nullable()->after('bio');
            $table->string('location')->nullable()->after('skills');
            $table->string('phone')->nullable()->after('location');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'bio', 'skills', 'location', 'phone']);
        });
    }
};
