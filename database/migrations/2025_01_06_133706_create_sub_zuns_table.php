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
        Schema::create('sub_zuns', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable()->default(Null);
            $table->text('desc')->nullable()->default(Null);
            $table->text('image');
            $table->enum('hidden', ['true', 'false'])->default('false');
            $table->foreignId('zun_id')->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_zuns');
    }
};
