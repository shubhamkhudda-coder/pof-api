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

            $table->string('phone')->nullable()->unique()->after('name');

            $table->decimal('wallet_balance', 12, 2)
                ->default(0)
                ->after('password');

            $table->string('referral_code')
                ->nullable()
                ->unique()
                ->after('wallet_balance');

            $table->string('referred_by')
                ->nullable()
                ->after('referral_code');

            $table->boolean('status')
                ->default(true)
                ->after('referred_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'wallet_balance',
                'referral_code',
                'referred_by',
                'status'
            ]);
        });
    }
};