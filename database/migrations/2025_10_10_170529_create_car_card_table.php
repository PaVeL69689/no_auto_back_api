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
        Schema::create('car_card', function (Blueprint $table) {
            $table->id();
            $table->integer('category_id');
            $table->integer('model_id');
            $table->integer('drive_id');
            $table->integer('transmission_id');
            $table->integer('bodywork_id');
            $table->integer('color_id');
            $table->boolean('sign');
            $table->integer('mark_id');
            $table->integer('engine_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('car_card');
    }
};
