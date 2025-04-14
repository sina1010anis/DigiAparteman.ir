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
        Schema::table('cost_requests', function (Blueprint $table) {
            $table->timestamp('date_start')->nullable()->default(Null)->after('follow');
            $table->timestamp('date_end')->nullable()->default(Null)->after('follow');
            $table->integer('yes_vote')->nullable()->default(Null)->after('follow');
            $table->integer('no_vote')->nullable()->default(Null)->after('follow');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cost_requests', function (Blueprint $table) {
            //
        });
    }
};
