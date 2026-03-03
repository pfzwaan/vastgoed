<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rental_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->string('file_path')->nullable();
            $table->decimal('rent_amount', 10, 2)->nullable();
            $table->decimal('service_costs', 10, 2)->nullable();
            $table->decimal('extra_services', 10, 2)->nullable();
            $table->decimal('energy_water', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_invoices');
    }
};
