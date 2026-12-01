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
        Schema::create('atendimentos', function (Blueprint $table) {

            $table->id();

            // Família atendida
            $table->foreignId('familia_id')
                ->constrained('familias')
                ->cascadeOnDelete();

            // Pessoa atendida
            $table->foreignId('pessoa_id')
                ->nullable()
                ->constrained('pessoas')
                ->nullOnDelete();

            // Data e hora do atendimento
            $table->dateTime('data_atendimento');

            // Tipo do atendimento
            $table->string('tipo', 100);

            // Pessoa/trabalhador responsável pelo atendimento
            $table->string('responsavel', 255)->nullable();

            // Descrição do atendimento
            $table->text('descricao')->nullable();

            // Encaminhamento realizado
            $table->text('encaminhamento')->nullable();

            // Observações
            $table->text('observacoes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('atendimentos');
    }
};