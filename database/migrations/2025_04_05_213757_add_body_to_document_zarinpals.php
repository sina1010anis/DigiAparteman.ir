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
        Schema::table('document_zarinpals', function (Blueprint $table) {
            $table->text('body')->nullable()->default(null);
            $table->enum('status', ['برسی دیجیتال آپارتمان', 'برسی زرین پال', 'رد شده توسط دیجیتال آپارتمان', 'رد شدن توسط زرین پال', 'تایید شدن اطلاعات', 'دریافت لینک پرداخت'])->default('برسی دیجیتال آپارتمان');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('document_zarinpals', function (Blueprint $table) {

        });
    }
};
