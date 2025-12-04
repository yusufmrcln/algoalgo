<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    // Only add columns that don't already exist to keep this migration idempotent
    if (!Schema::hasColumn('orders', 'customer_name')
        || !Schema::hasColumn('orders', 'payment_method')
        || !Schema::hasColumn('orders', 'estimated_minutes')
        || !Schema::hasColumn('orders', 'completed_at')) {

        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'customer_name')) {
                $table->string('customer_name')->nullable()->after('table_id');
            }

            if (!Schema::hasColumn('orders', 'payment_method')) {
                $table->string('payment_method')->nullable()->after('customer_name'); // ovo, gopay, cash, dll
            }

            if (!Schema::hasColumn('orders', 'estimated_minutes')) {
                $table->integer('estimated_minutes')->nullable()->after('payment_method'); // estimasi dalam menit
            }

            if (!Schema::hasColumn('orders', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('estimated_minutes');
            }
        });
    }
}

public function down()
{
    // Drop only columns that exist to avoid errors when rolling back
    $columns = [];
    if (Schema::hasColumn('orders', 'customer_name')) {
        $columns[] = 'customer_name';
    }
    if (Schema::hasColumn('orders', 'payment_method')) {
        $columns[] = 'payment_method';
    }
    if (Schema::hasColumn('orders', 'estimated_minutes')) {
        $columns[] = 'estimated_minutes';
    }
    if (Schema::hasColumn('orders', 'completed_at')) {
        $columns[] = 'completed_at';
    }

    if (count($columns) > 0) {
        Schema::table('orders', function (Blueprint $table) use ($columns) {
            $table->dropColumn($columns);
        });
    }
    // untuk enum revert butuh effort lebih
}
};
