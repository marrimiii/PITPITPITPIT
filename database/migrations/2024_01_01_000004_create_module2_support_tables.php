<?php
// FILE: database/migrations/2024_01_01_000004_create_module2_support_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Staff Assignment Table
        Schema::create('renter_staff_assignment', function (Blueprint $table) {
            $table->increments('assignment_id');
            $table->integer('renter_no');
            $table->integer('staff_no');
            $table->timestamp('assigned_at')->useCurrent();
            $table->string('assigned_by', 100)->nullable();

            $table->unique(['renter_no', 'staff_no']);
            $table->foreign('renter_no')->references('renter_no')->on('renter')->onDelete('cascade');
            $table->foreign('staff_no')->references('staff_no')->on('staff')->onDelete('cascade');
        });

        // Activity Log Table
        Schema::create('renter_activity_log', function (Blueprint $table) {
            $table->increments('log_id');
            $table->integer('renter_no');
            $table->string('action', 50);
            $table->timestamp('performed_at')->useCurrent();
            $table->text('details')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('renter_activity_log');
        Schema::dropIfExists('renter_staff_assignment');
    }
};
