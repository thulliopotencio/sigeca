<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimentacoes_estoque', function (Blueprint $table) {
            $table->id();

            // Tipo de movimentação
            $table->enum('tipo', ['entrada', 'saida']);

            // Data em que ocorreu a movimentação
            $table->date('data_movimentacao');

            // Família beneficiada, quando for uma distribuição
            $table->foreignId('familia_id')
                ->nullable()
                ->constrained('familias')
                ->nullOnDelete();

            // Usuário responsável pelo registro
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Observações gerais
            $table->text('observacao')->nullable();

            $table->timestamps();

            $table->index('tipo');
            $table->index('data_movimentacao');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimentacoes_estoque');
    }
};
