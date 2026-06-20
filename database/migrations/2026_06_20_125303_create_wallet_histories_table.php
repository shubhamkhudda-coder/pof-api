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
        Schema::create('wallet_histories', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id')->nullable();

            $table->string('user_name');

            $table->string('ref_type'); // result_win, deposit, withdraw, bonus

            $table->enum('type', ['credit', 'debit']);

            $table->decimal('amount', 12, 2);

            $table->unsignedBigInteger('game_id')->nullable();

            $table->string('game_name')->nullable();

            $table->string('result_number')->nullable();

            $table->text('note')->nullable();

            $table->timestamps();

            $table->index('user_id');
            $table->index('game_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallet_histories');
    }
};