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
        Schema::create('bets', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id')->nullable();

            $table->string('user_name');
            $table->string('phone');

            $table->unsignedBigInteger('game_id')->nullable();

            $table->string('game_name');

            $table->string('bet_type'); // JODI, HARUF, CROSSING, NO_TO_NO

            $table->string('number');

            $table->decimal('amount', 12, 2);

            $table->enum('result', ['win', 'loss', 'pending'])
                ->default('pending');

            $table->enum('result_status', ['pending', 'processed'])
                ->default('pending');

            $table->decimal('winning_amount', 12, 2)
                ->default(0);

            $table->timestamp('processed_at')->nullable();

            $table->timestamps();

            $table->index('user_id');
            $table->index('game_id');
            $table->index('phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bets');
    }
};