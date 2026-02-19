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
         Schema::table('partners', function (Blueprint $table) {
            // Adicionando a coluna 'contract_start_date' para o início do contrato
            $table->date('contract_start_date')->nullable(); // Pode ser nula, caso o contrato ainda não tenha começado

            // Adicionando a coluna 'contract_end_date' para o fim do contrato
            $table->date('contract_end_date')->nullable(); // Pode ser nula, caso o contrato não tenha terminado
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('partners', function (Blueprint $table)
        {
            // Removendo as colunas, caso a migração seja revertida
            $table->dropColumn(['contract_start_date', 'contract_end_date']);
        });
    }
};
