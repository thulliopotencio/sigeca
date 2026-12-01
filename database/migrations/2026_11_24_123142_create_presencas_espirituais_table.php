<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presencas_espirituais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tratamento_id')
                ->constrained('tratamentos_espirituais')
                ->cascadeOnDelete();
            $table->foreignId('assistido_id')
                ->constrained('assistidos_espirituais')
                ->cascadeOnDelete();
            $table->date('data_presenca');
            $table->string('tipo', 30); // reuniao_publica | tratamento_quarta
            $table->unsignedTinyInteger('ordem_quarta')->nullable(); // 1 a 4 quando tratamento_quarta
            $table->timestamps();

            $table->unique(['tratamento_id', 'data_presenca', 'tipo'], 'presenca_unica_ciclo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presencas_espirituais');
    }
};