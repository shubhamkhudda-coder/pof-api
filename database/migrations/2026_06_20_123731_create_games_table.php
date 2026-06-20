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
        Schema::create('games', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('hindi')->nullable();

            $table->string('open_time')->nullable();
            $table->string('close_time')->nullable();

            $table->string('result')->nullable();
            $table->string('result_time')->nullable();

            $table->boolean('is_enabled')->default(true);

            $table->string('icon')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};