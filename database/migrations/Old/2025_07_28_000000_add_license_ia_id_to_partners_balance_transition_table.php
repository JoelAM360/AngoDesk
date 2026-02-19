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
        Schema::table('partner_balance_transactions', function (Blueprint $table)
        {
            $table->foreignId('license_ia_id')
            ->after('license_id')
            ->nullable()
            ->constrained()
            ->onDelete('set null');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('partner_balance_transactions', function (Blueprint $table)
        {
            $table->dropColumn('license_ia_id');
        });
    }
};