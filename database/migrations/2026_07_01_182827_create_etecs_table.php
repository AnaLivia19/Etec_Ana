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
Schema::create('etecs', function (Blueprint $table) {
    $table->id();

    $table->string('nome');
    $table->longText('historia');
    $table->text('missao');
    $table->text('visao');
    $table->text('valores');

    $table->string('endereco');
    $table->string('telefone');
    $table->string('email');
    $table->string('imagem')->nullable();

    $table->timestamps();
});
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etecs');
    }
};
