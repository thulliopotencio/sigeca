<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('matriculas', function (Blueprint $table) {
            $table->string('nome', 255)->nullable()->after('pessoa_id');
            $table->string('telefone', 30)->nullable()->after('nome');
        });

        // Preserva o nome dos alunos já matriculados.
        DB::table('matriculas')
            ->join('pessoas', 'matriculas.pessoa_id', '=', 'pessoas.id')
            ->update([
                'matriculas.nome' => DB::raw('pessoas.nome')
            ]);

        Schema::table('matriculas', function (Blueprint $table) {
            $table->dropForeign(['pessoa_id']);
            $table->foreignId('pessoa_id')
                ->nullable()
                ->change();

            $table->foreign('pessoa_id')
                ->references('id')
                ->on('pessoas')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('matriculas', function (Blueprint $table) {
            $table->dropForeign(['pessoa_id']);
            $table->foreignId('pessoa_id')
                ->nullable(false)
                ->change();

            $table->foreign('pessoa_id')
                ->references('id')
                ->on('pessoas')
                ->restrictOnDelete();

            $table->dropColumn(['nome', 'telefone']);
        });
    }
};
