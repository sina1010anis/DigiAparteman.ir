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
        Schema::create('index_topers', function (Blueprint $table) {
            $table->id();
            $table->string('model_software');
            $table->string('name_software');
            $table->string('text_software');
            $table->string('gift_software');
            $table->string('image_software');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('index_topers');
    }
};
