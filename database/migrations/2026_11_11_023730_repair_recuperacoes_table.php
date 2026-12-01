<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('recuperacoes')) {
            Schema::create('recuperacoes', function (Blueprint $table) {
                $table->id();

                $table->foreignId('matricula_id')
                    ->constrained('matriculas')
                    ->restrictOnDelete();

                $table->foreignId('aula_id')
                    ->constrained('aulas')
                    ->restrictOnDelete();

                $table->unsignedInteger('faltas_zeradas')->default(0);

                $table->date('data_recuperacao');

                $table->text('observacoes')->nullable();

                $table->timestamps();

                $table->index(['matricula_id', 'data_recuperacao']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('recuperacoes');
    }
};
