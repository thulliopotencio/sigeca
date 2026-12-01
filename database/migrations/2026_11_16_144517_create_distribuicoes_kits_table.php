<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('distribuicoes_kits', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kit_id')
                ->constrained('kits')
                ->restrictOnDelete();

            $table->foreignId('pessoa_id')
                ->constrained('pessoas')
                ->restrictOnDelete();

            $table->foreignId('familia_id')
                ->constrained('familias')
                ->restrictOnDelete();

            $table->unsignedInteger('quantidade');

            $table->date('data_distribuicao');

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('observacao')->nullable();

            $table->timestamps();

            $table->index('data_distribuicao');
            $table->index(['kit_id', 'familia_id']);
            $table->index('pessoa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distribuicoes_kits');
    }
};
