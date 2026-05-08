<?php
// FILE: database/migrations/2024_01_01_000005_create_property_for_rent_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_for_rent', function (Blueprint $table) {
            $table->integer('property_no')->primary();
            $table->string('street', 100);
            $table->string('area', 100);
            $table->string('city', 100);
            $table->string('postcode', 20);
            $table->string('property_type', 50);
            $table->integer('no_of_rooms')->nullable();
            $table->decimal('monthly_rent', 10, 2)->nullable();
            $table->integer('owner_no');
            $table->integer('branch_no');
            $table->integer('staff_no');

            $table->foreign('owner_no')->references('owner_no')->on('owner');
            $table->foreign('branch_no')->references('branch_no')->on('branch_office');
            $table->foreign('staff_no')->references('staff_no')->on('staff');
        });

        // Auto-increment sequence for property_no
        DB::statement('CREATE SEQUENCE IF NOT EXISTS property_for_rent_property_no_seq');
        DB::statement("ALTER TABLE property_for_rent ALTER COLUMN property_no SET DEFAULT nextval('property_for_rent_property_no_seq')");
    }

    public function down(): void
    {
        Schema::dropIfExists('property_for_rent');
        DB::statement('DROP SEQUENCE IF EXISTS property_for_rent_property_no_seq');
    }
};
