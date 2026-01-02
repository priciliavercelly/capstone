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
        Schema::table('transactions', function (Blueprint $table) {
            $table->decimal('makanan', 10, 2)->nullable()->after('payment_type');
            $table->decimal('minuman', 10, 2)->nullable()->after('makanan');
            $table->decimal('delivery', 10, 2)->nullable()->after('minuman');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['makanan', 'minuman', 'delivery']);
        });
    }
};
