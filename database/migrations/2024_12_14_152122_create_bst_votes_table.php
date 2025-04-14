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
        Schema::create('bst_votes', function (Blueprint $table) {
            $table->id();
            $table->text('elt');
            $table->text('desc');
            $table->timestamp('date_start')->nullable()->delete(Null);
            $table->timestamp('date_end')->nullable()->delete(Null);
            $table->foreignId('world_id')->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bst_votes');
    }
};
