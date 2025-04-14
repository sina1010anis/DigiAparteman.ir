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
        Schema::create('bill_privates', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('code_sharing');
            $table->string('code_pay');
            $table->string('price');
            $table->foreignId('bill_type_id')->constrained();
            $table->foreignId('user_id')->constrained();
            $table->text('image')->nullable()->default(null);
            $table->enum('status', ['پرداخت شده', 'منتظر پرداخت'])->default('منتظر پرداخت');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bill_privates');
    }
};
