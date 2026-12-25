<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE units DROP CONSTRAINT IF EXISTS units_unit_type_check');
            DB::statement("ALTER TABLE units ADD CONSTRAINT units_unit_type_check CHECK (unit_type IN ('flat', 'shop', 'office', 'plot'))");
        } elseif ($driver === 'mysql') {
            DB::statement("ALTER TABLE units MODIFY COLUMN unit_type ENUM('flat', 'shop', 'office', 'plot') NOT NULL DEFAULT 'flat'");
        }
        // SQLite in-memory tests do not support ALTER TABLE ... DROP CONSTRAINT
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE units DROP CONSTRAINT IF EXISTS units_unit_type_check');
            DB::statement("ALTER TABLE units ADD CONSTRAINT units_unit_type_check CHECK (unit_type IN ('flat', 'shop', 'office'))");
        } elseif ($driver === 'mysql') {
            DB::statement("ALTER TABLE units MODIFY COLUMN unit_type ENUM('flat', 'shop', 'office') NOT NULL DEFAULT 'flat'");
        }
    }
};
