<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('car_id')->nullable()->constrained('cars')->nullOnDelete();
            $table->string('payment_type')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('gateway')->nullable();
            $table->string('transaction_id')->nullable();
            $table->text('payment_instructions')->nullable();
            $table->timestamp('expires_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['car_id']);
            $table->dropColumn([
                'car_id',
                'payment_type',
                'bank_name',
                'gateway',
                'transaction_id',
                'payment_instructions',
                'expires_at',
            ]);
        });
    }
};
