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
        //  آقای حسینی، مدیر ۴۰ ساله مجتمع ۲۰ واحدی که با Excel کار می‌کنه و همیشه از دیر پرداخت شدن شارژ شاکیه
        Schema::create('c_r_m_s', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable()->default(Null);
            $table->string('age')->nullable()->default(Null);
            $table->string('home_size')->nullable()->default(Null);
            $table->string('address')->nullable()->default(Null);
            $table->string('mobile')->nullable()->default(Null);
            $table->string('problem')->nullable()->default(Null);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('c_r_m_s');
    }
};
