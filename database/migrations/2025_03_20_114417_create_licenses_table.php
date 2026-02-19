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
        Schema::create('licenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('partner_id')->constrained('partners')->onDelete('cascade');
            $table->foreignId('technician_id')->nullable()->constrained('technicians')->onDelete('set null');
            $table->string('tipo_licenca');
            $table->date('data_solicitacao');
            $table->time('hora_solicitacao');
            $table->string('modulo');
            $table->string('PC_nome');
            $table->string('sistema_operativo');
            $table->string('processador');
            $table->string('hd');
            $table->string('placa');
            $table->string('hash');
            $table->integer('tempo')->default(365);
            $table->enum('estado',['Pendente', 'Activo', 'Bloqueado', 'Expirado'])->default('Pendente');
            $table->date('data_create')->default(now());
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('licenses');
    }
};
