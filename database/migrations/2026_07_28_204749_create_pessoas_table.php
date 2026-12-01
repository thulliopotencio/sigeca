<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pessoas', function (Blueprint $table) {

            $table->id();

            $table->foreignId('familia_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('nome');

            $table->string('cpf',20)->nullable();

            $table->string('rg',20)->nullable();

            $table->date('data_nascimento')->nullable();

            $table->string('sexo',20)->nullable();

            $table->string('parentesco',50);

            $table->string('telefone',20)->nullable();

            $table->string('email')->nullable();

            $table->string('estado_civil')->nullable();

            $table->string('escolaridade')->nullable();

            $table->string('profissao')->nullable();

            $table->decimal('renda',10,2)->nullable();

            $table->text('observacoes')->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pessoas');
    }
};