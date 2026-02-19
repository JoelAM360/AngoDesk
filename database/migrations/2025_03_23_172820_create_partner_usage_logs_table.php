<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('partner_usage_logs', function (Blueprint $table)
        {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('partner_id')->nullable()->constrained()->onDelete('cascade');
            $table->timestamp('session_start')->nullable();
            $table->timestamp('session_end')->nullable();
            $table->integer('duration_seconds')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->string('session_id')->nullable();
            $table->text('actions_performed')->nullable(); // JSON das ações realizadas (rotas acessadas)
            $table->string('exit_method')->nullable(); // Normal logout, session timeout, browser closed, etc.
            $table->timestamps();

            // Índices para melhorar performance de consultas
            $table->index('session_start');
            $table->index('session_end');
            $table->index('partner_id');
        });

        // Tabela para estatísticas agregadas (para relatórios mais rápidos)
        Schema::create('partner_usage_stats', function (Blueprint $table)
        {
            $table->id();
            $table->foreignId('partner_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->integer('total_sessions')->default(0);
            $table->integer('total_time_seconds')->default(0);
            $table->integer('avg_session_seconds')->default(0);
            $table->json('hourly_distribution')->nullable(); // JSON com distribuição por hora
            $table->json('weekday_distribution')->nullable(); // JSON com distribuição por dia da semana
            $table->timestamps();

            // Índices
            $table->unique(['partner_id', 'date']);
            $table->index('date');
        });

        // Adicionar coluna para estatísticas gerais do parceiro
        Schema::table('partners', function (Blueprint $table)
        {
            $table->integer('total_usage_seconds')->default(0)->after('terms_accepted_at');
            $table->integer('total_sessions')->default(0)->after('total_usage_seconds');
            $table->timestamp('last_activity_at')->nullable()->after('total_sessions');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('partners', function (Blueprint $table)
        {
            $table->dropColumn(['total_usage_seconds', 'total_sessions', 'last_activity_at']);
        });

        Schema::dropIfExists('partner_usage_stats');
        Schema::dropIfExists('partner_usage_logs');
    }
};
