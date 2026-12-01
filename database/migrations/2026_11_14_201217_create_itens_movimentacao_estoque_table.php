<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('itens_movimentacao_estoque', function (Blueprint $table) {
            $table->id();

            // Movimentação à qual o item pertence
            $table->foreignId('movimentacao_id')
                ->constrained('movimentacoes_estoque')
                ->cascadeOnDelete();

            // Produto movimentado
            $table->foreignId('mantimento_id')
                ->constrained('mantimentos')
                ->restrictOnDelete();

            // Quantidade movimentada
            $table->decimal('quantidade', 10, 3);

            // Informações do lote
            $table->string('lote', 100)->nullable();

            // Validade do produto
            $table->date('validade')->nullable();

            $table->timestamps();

            $table->index('mantimento_id');
            $table->index('validade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('itens_movimentacao_estoque');
    }
};
