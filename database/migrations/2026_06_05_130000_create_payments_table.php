<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            if (!Schema::hasColumn('payments', 'booking_id')) {
                $table->unsignedBigInteger('booking_id')->nullable()->index()->after('user_id');
            }
            if (!Schema::hasColumn('payments', 'order_id')) {
                $table->string('order_id')->nullable()->unique()->after('booking_id');
            }
            if (!Schema::hasColumn('payments', 'bank')) {
                $table->string('bank')->nullable()->after('method');
            }
            if (!Schema::hasColumn('payments', 'va_number')) {
                $table->string('va_number')->nullable()->after('bank');
            }
            if (!Schema::hasColumn('payments', 'snap_token')) {
                $table->string('snap_token')->nullable()->after('va_number');
            }
            if (!Schema::hasColumn('payments', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('snap_token');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $columns = ['booking_id','order_id','bank','va_number','snap_token','paid_at'];
            foreach ($columns as $col) {
                if (Schema::hasColumn('payments', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
