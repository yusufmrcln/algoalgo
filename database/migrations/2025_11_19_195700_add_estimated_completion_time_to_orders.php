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
        // Add only missing columns/indexes to avoid duplicate column/index errors
        if (!Schema::hasColumn('orders', 'estimated_completion_at')
            || !Schema::hasColumn('orders', 'actual_completion_at')
            || !Schema::hasColumn('orders', 'subtotal')
            || !Schema::hasColumn('orders', 'discount')
            || !Schema::hasColumn('orders', 'additional_charges')
            || !Schema::hasColumn('orders', 'order_number')) {

            Schema::table('orders', function (Blueprint $table) {
                if (!Schema::hasColumn('orders', 'estimated_completion_at')) {
                    $table->dateTime('estimated_completion_at')->nullable()->after('completed_at');
                }

                if (!Schema::hasColumn('orders', 'actual_completion_at')) {
                    $table->dateTime('actual_completion_at')->nullable()->after('estimated_completion_at');
                }

                if (!Schema::hasColumn('orders', 'subtotal')) {
                    $table->decimal('subtotal', 10, 2)->default(0)->after('total_price');
                }

                if (!Schema::hasColumn('orders', 'discount')) {
                    $table->decimal('discount', 10, 2)->default(0)->after('subtotal');
                }

                if (!Schema::hasColumn('orders', 'additional_charges')) {
                    $table->decimal('additional_charges', 10, 2)->default(0)->after('discount');
                }

                if (!Schema::hasColumn('orders', 'order_number')) {
                    $table->string('order_number')->unique()->nullable()->after('id');
                }

                // add index only if column exists and index not present
                if (Schema::hasColumn('orders', 'order_number')) {
                    $table->index('order_number');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop only existing columns to avoid errors during rollback
        $columns = [];
        if (Schema::hasColumn('orders', 'estimated_completion_at')) {
            $columns[] = 'estimated_completion_at';
        }
        if (Schema::hasColumn('orders', 'actual_completion_at')) {
            $columns[] = 'actual_completion_at';
        }
        if (Schema::hasColumn('orders', 'subtotal')) {
            $columns[] = 'subtotal';
        }
        if (Schema::hasColumn('orders', 'discount')) {
            $columns[] = 'discount';
        }
        if (Schema::hasColumn('orders', 'additional_charges')) {
            $columns[] = 'additional_charges';
        }
        if (Schema::hasColumn('orders', 'order_number')) {
            // if there is an index, drop it first
            try {
                Schema::table('orders', function (Blueprint $table) {
                    $table->dropIndex(['order_number']);
                });
            } catch (\Throwable $e) {
                // ignore if index does not exist
            }
            $columns[] = 'order_number';
        }

        if (count($columns) > 0) {
            Schema::table('orders', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};
