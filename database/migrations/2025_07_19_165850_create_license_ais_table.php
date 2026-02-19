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
        Schema::connection('mysql_secondary')
        ->create('license_ais', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_empresa'); //ID da Empresa
            $table->string('license_key')->unique();
            $table->string('tempo'); //Status da Licença
            $table->date('activation_date'); //Data de Ativação
            $table->date('expiration_date'); //Data de Renovação
            $table->boolean('is_active')->default(true); //Status da Licença Ativa
            $table->unsignedBigInteger('user_id'); // ID do Usuário
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('mysql_secondary')->dropIfExists('license_ais');
    }
};
