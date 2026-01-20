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
            $table->enum('role', ['administrador', 'terapeuta', 'visitante'])->default('visitante')->after('email');
            $table->string('phone')->nullable()->after('role');
            $table->timestamp('phone_verified_at')->nullable()->after('phone');
            $table->string('profile_photo_path')->nullable()->after('phone_verified_at');
            $table->string('email_verification_code')->nullable()->after('profile_photo_path');
            $table->string('phone_verification_code')->nullable()->after('email_verification_code');
            $table->timestamp('email_verification_code_expires_at')->nullable()->after('email_verification_code');
            $table->timestamp('phone_verification_code_expires_at')->nullable()->after('phone_verification_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'phone',
                'phone_verified_at',
                'profile_photo_path',
                'email_verification_code',
                'phone_verification_code',
                'email_verification_code_expires_at',
                'phone_verification_code_expires_at',
            ]);
        });
    }
};
