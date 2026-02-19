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
        Schema::create('terms_acceptances', function (Blueprint $table)
        {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('terms_version')->nullable(); // Versão dos termos aceitos
            $table->timestamp('accepted_at'); // Data e hora do aceite
            $table->string('ip_address', 45)->nullable(); // Endereço IP do usuário no momento do aceite
            $table->timestamps();
        });

        // Adicionando coluna has_accepted_terms na tabela partners
        Schema::table('partners', function (Blueprint $table)
        {
            $table->boolean('has_accepted_terms')->default(false);
            $table->timestamp('terms_accepted_at')->nullable();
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
            $table->dropColumn(['has_accepted_terms', 'terms_accepted_at']);
        });

        Schema::dropIfExists('terms_acceptances');
    }
};
