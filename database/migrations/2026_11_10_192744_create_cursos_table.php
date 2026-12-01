<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cursos', function (Blueprint $table) {

            $table->id();

            $table->string('nome', 150);

            $table->text('descricao')->nullable();

            $table->string('responsavel', 150)->nullable();

            $table->date('data_inicio')->nullable();

            $table->date('data_fim')->nullable();

            $table->string('horario', 100)->nullable();

            $table->string('local', 150)->nullable();

            $table->string('situacao', 30)->default('Ativo');

            $table->text('observacoes')->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cursos');
    }
};