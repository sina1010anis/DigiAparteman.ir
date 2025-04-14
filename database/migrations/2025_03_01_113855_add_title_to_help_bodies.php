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
        Schema::table('help_bodies', function (Blueprint $table) {
            $table->string('title');
            $table->text('desc');
            $table->text('link_video');
            $table->text('end_desc')->nullable()->default(null);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('help_bodies', function (Blueprint $table) {
            //
        });
    }
};
