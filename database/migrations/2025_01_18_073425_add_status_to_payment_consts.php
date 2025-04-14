<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('payment_consts', function (Blueprint $table) {
            $table->enum('status', ['برسی شد', 'برسی نشده'])->default('برسی نشده');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_consts', function (Blueprint $table) {
            //
        });
    }
};
