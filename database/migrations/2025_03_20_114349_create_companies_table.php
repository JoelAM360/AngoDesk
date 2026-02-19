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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('nome_proprietario');
            $table->string('numero_proprietario');
            $table->text('tipo_de_negocio');
            $table->string('nif')->unique();
            $table->string('regime');
            $table->string('contacto');
            $table->string('email')->unique();
            $table->string('provincia');
            $table->string('cidade');
            $table->string('endereco');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
