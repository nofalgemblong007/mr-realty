<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE properties MODIFY COLUMN type ENUM('rumah','apartemen','ruko','kios','office','gudang','tanah','villa','condotel','commercial') NOT NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE properties MODIFY COLUMN type ENUM('ruko','apartment','office','gudang') NOT NULL");
    }
};