<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'is_admin')) {
                $table->boolean('is_admin')->default(false)->after('password');
            }
            if (!Schema::hasColumn('users', 'ativo')) {
                $table->boolean('ativo')->default(true)->after('is_admin');
            }
        });

        // Garante que usuários já cadastrados antes dessa mudança não percam acesso
        DB::table('users')->update([
            'is_admin' => true,
            'ativo' => true,
        ]);

        Schema::create('modulo_usuario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('modulo', 60);
            $table->timestamps();

            $table->unique(['user_id', 'modulo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modulo_usuario');

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'ativo')) {
                $table->dropColumn('ativo');
            }
            if (Schema::hasColumn('users', 'is_admin')) {
                $table->dropColumn('is_admin');
            }
        });
    }
};
