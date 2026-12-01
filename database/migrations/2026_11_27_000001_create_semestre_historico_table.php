<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('semestre_historico', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('curso_id')->index();
            $table->string('curso_nome', 150);
            $table->string('periodo', 100)->nullable();
            $table->string('responsavel', 150)->nullable();
            $table->string('horario', 100)->nullable();
            $table->string('local', 150)->nullable();
            $table->date('data_inicio')->nullable();
            $table->date('data_fim')->nullable();
            $table->date('data_encerramento')->nullable();
            $table->unsignedInteger('total_matriculas')->default(0);
            $table->unsignedInteger('total_cursando')->default(0);
            $table->unsignedInteger('total_aprovados')->default(0);
            $table->unsignedInteger('total_reprovados')->default(0);
            $table->unsignedInteger('total_aulas')->default(0);
            $table->json('alunos_snapshot')->nullable();
            $table->json('aulas_snapshot')->nullable();
            $table->unsignedBigInteger('finalizado_por')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('semestre_historico');
    }
};