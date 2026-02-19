<?php
// Now update the partners migration to include the one-to-one relationship with users
// File: 2025_03_11_072732_create_partners_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('partners', function (Blueprint $table)
        {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->onDelete('cascade'); // Added relationship to users
            $table->string('company_name');
            $table->string('responsible_name');
            $table->string('nif')->nullable();
            $table->string('logo')->nullable();
            $table->date('registration_date')->nullable();
            $table->foreignId('city_id')->nullable()->constrained('cities')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partners');
    }
};