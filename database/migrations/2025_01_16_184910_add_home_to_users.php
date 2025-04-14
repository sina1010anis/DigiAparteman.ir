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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('home_type', ['مالک', 'اجاره'])->after('role_id')->nullable()->default(Null);
            $table->string('home_room')->after('role_id')->nullable()->default(Null);
            $table->enum('home_store', ['دارد', 'ندارد'])->after('role_id')->nullable()->default(Null);
            $table->enum('home_parking', ['دارد', 'ندارد'])->after('role_id')->nullable()->default(Null);
            $table->string('home_family')->after('role_id')->nullable()->default(Null);
            $table->string('home_size')->after('role_id')->nullable()->default(Null);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
