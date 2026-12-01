<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aulas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('curso_id')
                ->constrained('cursos')
                ->restrictOnDelete();

            $table->date('data');

            $table->string('tipo', 30)->default('Normal');

            $table->string('titulo', 150)->nullable();

            $table->text('descricao')->nullable();

            $table->timestamps();

            $table->index(['curso_id', 'data']);
        });

        Schema::create('frequencias', function (Blueprint $table) {
            $table->id();

            $table->foreignId('aula_id')
                ->constrained('aulas')
                ->cascadeOnDelete();

            $table->foreignId('matricula_id')
                ->constrained('matriculas')
                ->restrictOnDelete();

            $table->string('situacao', 20)->default('Presente');

            $table->text('observacoes')->nullable();

            $table->timestamps();

            $table->unique(['aula_id', 'matricula_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('frequencias');
        Schema::dropIfExists('aulas');
    }
};
