<?php
// FILE: database/migrations/2024_01_01_000003_create_renter_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('renter', function (Blueprint $table) {
            $table->integer('renter_no')->primary();
            // Auto-increment workaround since we use custom PK name:
            // We'll use a sequence via raw statement below
            $table->string('first_name', 50);
            $table->string('last_name', 50);
            $table->string('address', 150);
            $table->string('telephone_no', 20);
            $table->string('preferred_type', 50)->nullable();
            $table->string('preferred_location', 100)->nullable();
            $table->decimal('max_rent', 10, 2)->nullable();
            $table->integer('staff_no');
            $table->integer('branch_no');

            $table->foreign('staff_no')->references('staff_no')->on('staff');
            $table->foreign('branch_no')->references('branch_no')->on('branch_office');
        });

        // Create auto-increment sequence for renter_no
        DB::statement('CREATE SEQUENCE IF NOT EXISTS renter_renter_no_seq');
        DB::statement("ALTER TABLE renter ALTER COLUMN renter_no SET DEFAULT nextval('renter_renter_no_seq')");
    }

    public function down(): void
    {
        Schema::dropIfExists('renter');
        DB::statement('DROP SEQUENCE IF EXISTS renter_renter_no_seq');
    }
};
