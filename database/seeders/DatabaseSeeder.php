<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Tenant;
use App\Models\Property;
use App\Models\Contract;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        $admin = User::create([
            'name' => 'Admin MR Realty',
            'email' => 'admin@mrrealty.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '6281234567890',
        ]);

        // Marketing 1
        $marketing1 = User::create([
            'name' => 'Ahmad Marketing',
            'email' => 'marketing1@mrrealty.com',
            'password' => Hash::make('password'),
            'role' => 'marketing',
            'phone' => '6281111111111',
        ]);

        // Marketing 2
        $marketing2 = User::create([
            'name' => 'Siti Marketing',
            'email' => 'marketing2@mrrealty.com',
            'password' => Hash::make('password'),
            'role' => 'marketing',
            'phone' => '6282222222222',
        ]);

        // Properties
        $prop1 = Property::create([
            'name' => 'Apartemen Sudirman Park Unit 12A',
            'address' => 'Jl. Sudirman No. 100, Jakarta Pusat',
            'type' => 'apartment',
            'price' => 50000000,
            'status' => 'rented',
        ]);

        $prop2 = Property::create([
            'name' => 'Ruko Gading Serpong B-10',
            'address' => 'Jl. Gading Serpong, Tangerang',
            'type' => 'ruko',
            'price' => 75000000,
            'status' => 'rented',
        ]);

        $prop3 = Property::create([
            'name' => 'Kantor Gedung Mix Use Lt.5',
            'address' => 'Jl. Thamrin No. 50, Jakarta',
            'type' => 'office',
            'price' => 60000000,
            'status' => 'available',
        ]);

        $prop4 = Property::create([
            'name' => 'Gudang Logistik Cikarang',
            'address' => 'Kawasan Industri Cikarang, Bekasi',
            'type' => 'gudang',
            'price' => 45000000,
            'status' => 'available',
        ]);

        // Tenants
        $tenant1 = Tenant::create([
            'name' => 'PT Teknologi Nusantara',
            'email' => 'budi@tech.co.id',
            'phone' => '6281234567890',
            'address' => 'Jl. Merdeka No. 10, Jakarta',
            'marketing_id' => $marketing1->id,
        ]);

        $tenant2 = Tenant::create([
            'name' => 'CV Maju Jaya',
            'email' => 'siti@majujaya.co.id',
            'phone' => '6289876543210',
            'address' => 'Jl. Mawar No. 5, Bandung',
            'marketing_id' => $marketing1->id,
        ]);

        $tenant3 = Tenant::create([
            'name' => 'Toko Elektronik Bersama',
            'email' => 'tokobesi@electronic.id',
            'phone' => '6285555555555',
            'address' => 'Jl. Asia Afrika No. 25, Bandung',
            'marketing_id' => $marketing2->id,
        ]);

        // Contracts
        // 1. Aktif (> 30 hari)
        Contract::create([
            'tenant_id' => $tenant1->id,
            'property_id' => $prop1->id,
            'start_date' => Carbon::now()->subMonths(6),
            'end_date' => Carbon::now()->addMonths(6),
            'price' => 50000000,
            'status' => 'active',
            'notes' => 'Kontrak aktif, perpanjangan 6 bulan',
        ]);

        // 2. Segera Habis (<= 30 hari)
        Contract::create([
            'tenant_id' => $tenant2->id,
            'property_id' => $prop2->id,
            'start_date' => Carbon::now()->subMonths(11),
            'end_date' => Carbon::now()->addDays(20),
            'price' => 75000000,
            'status' => 'expiring',
            'notes' => 'Kontrak akan habis dalam 20 hari',
        ]);

        // 3. Mendesak (<= 7 hari)
        Contract::create([
            'tenant_id' => $tenant3->id,
            'property_id' => $prop3->id,
            'start_date' => Carbon::now()->subMonths(11),
            'end_date' => Carbon::now()->addDays(5),
            'price' => 60000000,
            'status' => 'urgent',
            'notes' => 'Kontrak mendesak, perlu follow up segera',
        ]);
    }
}