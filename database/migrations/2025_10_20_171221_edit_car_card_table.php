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
        Schema::table('car_card', function (Blueprint $table) {
            $table->float('mileage', precision: 53);
            $table->year('year');
            $table->string('description');
            $table->float('price', precision: 53);
            $table->integer('modification_id');
            $table->integer('complectation_id')->nullable();
            $table->string('availability');
            $table->integer('user_id');
            $table->string('location');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('car_card', function (Blueprint $table) {
            $table->dropColumn('mileage');
            $table->dropColumn('description');
            $table->dropColumn('year');
            $table->dropColumn('price');
        });
    }
};
