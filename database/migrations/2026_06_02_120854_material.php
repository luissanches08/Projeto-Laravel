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
    Schema::create('materiais', function (Blueprint $table) {
        $table->id();

        $table->string('nome');
        $table->string('fabricante');
        $table->string('unidade_medida');
        $table->string('cor');
        $table->string('textura');
        $table->string('material_fabricacao');

        $table->decimal('peso', 10, 2);

        $table->date('data_validade')->nullable();

        $table->integer('quantidade_estoque');
        $table->integer('estoque_minimo');

        $table->foreignId('categorias_id')
              ->constrained('categorias')
              ->onDelete('cascade');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
