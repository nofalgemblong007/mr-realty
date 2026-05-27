<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop existing tables that need restructuring
        Schema::dropIfExists('tenants');
        Schema::dropIfExists('properties');
        Schema::dropIfExists('rental_contracts');
        
        // Create new tenants table with required schema
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_name');
            $table->string('company_name')->nullable();
            $table->string('phone', 20);
            $table->string('email')->unique();
            $table->text('address')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
        
        // Create new properties table with required schema
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('property_name');
            $table->string('location')->nullable();
            $table->string('floor')->nullable();
            $table->string('unit_number')->nullable();
            $table->decimal('rental_price', 15, 2);
            $table->text('description')->nullable();
            $table->timestamps();
        });
        
        // Create new lease_contracts table with required schema
        Schema::create('lease_contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('property_id')->constrained('properties')->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('lease_price', 15, 2);
            $table->text('notes')->nullable();
            $table->enum('status', ['active', 'expired', 'terminated'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lease_contracts');
        Schema::dropIfExists('properties');
        Schema::dropIfExists('tenants');
    }
};