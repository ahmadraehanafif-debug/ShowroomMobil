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
            $table->string('phone')->nullable()->after('email');
            $table->string('ktp_number')->nullable()->after('phone');
            $table->text('ktp_address')->nullable()->after('ktp_number');
            $table->text('domicile_address')->nullable()->after('ktp_address');
            $table->string('ktp_file_path')->nullable()->after('domicile_address');
            $table->string('selfie_path')->nullable()->after('ktp_file_path');
            $table->boolean('is_verified')->default(false)->after('selfie_path');
            $table->timestamp('verified_at')->nullable()->after('is_verified');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'ktp_number',
                'ktp_address',
                'domicile_address',
                'ktp_file_path',
                'selfie_path',
                'is_verified',
                'verified_at',
            ]);
        });
    }
};
