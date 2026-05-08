<?php
// FILE: database/migrations/2024_01_01_000004b_create_owner_table.php
// NOTE: This must run BEFORE property_for_rent (000005)

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('owner', function (Blueprint $table) {
            $table->integer('owner_no')->primary();
            $table->string('full_name', 100);
            $table->string('address', 150);
            $table->string('telephone_no', 20);
        });

        // Auto-increment sequence for owner_no
        \DB::statement('CREATE SEQUENCE IF NOT EXISTS owner_owner_no_seq');
        \DB::statement("ALTER TABLE owner ALTER COLUMN owner_no SET DEFAULT nextval('owner_owner_no_seq')");
    }

    public function down(): void
    {
        Schema::dropIfExists('owner');
        \DB::statement('DROP SEQUENCE IF EXISTS owner_owner_no_seq');
    }
};
