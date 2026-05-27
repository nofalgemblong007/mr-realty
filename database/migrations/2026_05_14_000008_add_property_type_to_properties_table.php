<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE properties ADD COLUMN property_type ENUM('Rumah','Apartemen','Ruko','Kios','Office','Gudang','Tanah','Villa','Condotel','Commercial Space') NULL AFTER type");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE properties DROP COLUMN property_type");
    }
};