<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matriculas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pessoa_id')
                ->constrained('pessoas')
                ->restrictOnDelete();

            $table->foreignId('curso_id')
                ->constrained('cursos')
                ->restrictOnDelete();

            $table->date('data_inicio')->nullable();
            $table->date('data_fim')->nullable();

            $table->string('situacao', 30)->default('Cursando');

            $table->date('data_resultado')->nullable();

            $table->text('observacoes')->nullable();

            $table->timestamps();

            $table->index(['pessoa_id', 'curso_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matriculas');
    }
};
