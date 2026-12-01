<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tratamentos_espirituais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assistido_id')
                ->constrained('assistidos_espirituais')
                ->cascadeOnDelete();
            $table->date('data_triagem');
            $table->date('quarta_1');
            $table->date('quarta_2');
            $table->date('quarta_3');
            $table->date('quarta_4');
            $table->string('status', 30)->default('em_tratamento'); // em_tratamento | finalizado
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tratamentos_espirituais');
    }
};