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
    Schema::create('packages', function (Illuminate\Database\Schema\Blueprint $table) {
        $table->id();
        $table->string('title');                 // Nome do pacote (ex: “Rio Clássico 3 dias”)
        $table->string('destination');           // Destino (ex: “Rio de Janeiro, RJ”)
        $table->text('description')->nullable(); // Descrição do pacote
        $table->decimal('price', 10, 2);         // Preço (ex: 1499.90)
        $table->unsignedSmallInteger('days');    // Duração em dias
        $table->string('image_url')->nullable(); // URL de imagem
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
