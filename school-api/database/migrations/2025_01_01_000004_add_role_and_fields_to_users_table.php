<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name')->after('name')->nullable();
            $table->string('last_name')->after('first_name')->nullable();
            $table->string('role')->default('school_admin')->after('email');
            $table->string('phone')->nullable()->after('role');
            $table->string('status')->default('active')->after('phone');
            $table->foreignId('school_id')->nullable()->constrained('schools')->nullOnDelete()->after('status');
            $table->string('avatar')->nullable()->after('school_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['first_name', 'last_name', 'role', 'phone', 'status', 'school_id', 'avatar']);
        });
    }
};
