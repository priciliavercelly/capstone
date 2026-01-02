<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Store menu and delivery as text (names/locations), keep original_amount numeric.
        DB::statement('ALTER TABLE transactions MODIFY makanan VARCHAR(255) NULL');
        DB::statement('ALTER TABLE transactions MODIFY minuman VARCHAR(255) NULL');
        DB::statement('ALTER TABLE transactions MODIFY delivery VARCHAR(255) NULL');
    }

    public function down(): void
    {
        // Revert to decimals if needed.
        DB::statement('ALTER TABLE transactions MODIFY makanan DECIMAL(10,2) NULL');
        DB::statement('ALTER TABLE transactions MODIFY minuman DECIMAL(10,2) NULL');
        DB::statement('ALTER TABLE transactions MODIFY delivery DECIMAL(10,2) NULL');
    }
};
