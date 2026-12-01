<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cursos', function (Blueprint $table) {
            $table->unsignedInteger('ordem')->default(0)->after('nome');
        });

        DB::table('cursos')->where('nome', 'Noções Básicas da Doutrina Espírita')->update(['ordem' => 1]);
        DB::table('cursos')->where('nome', 'Nosso Lar')->update(['ordem' => 2]);
        DB::table('cursos')->where('nome', 'Passe')->update(['ordem' => 3]);
        DB::table('cursos')->where('nome', 'Corrente Magnética')->update(['ordem' => 4]);
        DB::table('cursos')->where('nome', 'Vibração')->update(['ordem' => 5]);
    }

    public function down(): void
    {
        Schema::table('cursos', function (Blueprint $table) {
            $table->dropColumn('ordem');
        });
    }
};
