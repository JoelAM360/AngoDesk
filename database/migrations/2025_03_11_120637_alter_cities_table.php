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
        // Verificar se os campos já existem antes de adicioná-los
        Schema::table('cities', function (Blueprint $table)
        {
            // Verifique se as colunas não existem antes de adicioná-las
            if (!Schema::hasColumn('cities', 'state'))
            {
                $table->string('state')->after('name');
            }

            if (!Schema::hasColumn('cities', 'country'))
            {
                $table->string('country')->default('Angola')->after('state');
            }

            if (!Schema::hasColumn('cities', 'code'))
            {
                $table->string('code')->nullable()->after('country');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cities', function (Blueprint $table)
        {
            // Remova as colunas adicionadas se precisar fazer rollback
            if (Schema::hasColumn('cities', 'state'))
            {
                $table->dropColumn('state');
            }

            if (Schema::hasColumn('cities', 'country'))
            {
                $table->dropColumn('country');
            }

            if (Schema::hasColumn('cities', 'code'))
            {
                $table->dropColumn('code');
            }
        });
    }
};