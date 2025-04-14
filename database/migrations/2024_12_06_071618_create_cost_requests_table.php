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
        Schema::create('cost_requests', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('elt');
            $table->text('desc');
            $table->string('price');
            $table->string('time');
            $table->foreignId('user_id')->constrained();
            $table->foreignId('category_id')->constrained();
            $table->foreignId('world_id')->constrained();
            $table->string('code');
            $table->enum('status', ['رد شده', 'تایید شده', 'در حال برسی'])->default('در حال برسی');
            $table->enum('follow', ['سمت مدیریت اصلی', 'سمت رایگیری ', 'سمت حسابداری '])->default('سمت مدیریت اصلی');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cost_requests');
    }
};
