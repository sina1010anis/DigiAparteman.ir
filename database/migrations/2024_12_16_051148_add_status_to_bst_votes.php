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
        Schema::table('bst_votes', function (Blueprint $table) {
            $table->enum('status', ['تایید شده', 'در حال برسی', 'رد شده'])->default('تایید شده');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bst_votes', function (Blueprint $table) {
            //
        });
    }
};
