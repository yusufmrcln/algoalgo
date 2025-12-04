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
        Schema::table('menus', function (Blueprint $table) {
            $table->decimal('discount', 5, 2)->default(0)->after('price')->comment('Diskon dalam persen');
            $table->boolean('is_active')->default(true)->after('discount')->comment('Status menu aktif/nonaktif');
            $table->timestamp('updated_by_admin_at')->nullable()->after('updated_at')->comment('Waktu terakhir diubah admin');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropColumn(['discount', 'is_active', 'updated_by_admin_at']);
        });
    }
};
