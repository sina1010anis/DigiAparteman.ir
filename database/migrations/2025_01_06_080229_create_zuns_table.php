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
        Schema::create('zuns', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('color')->default('#b1d3e7');
            $table->foreignId('world_id')->constrained();
            $table->enum('hidden', ['true', 'false'])->default('false');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zuns');
    }
};
