
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pessoas', function (Blueprint $table) {
            $table->dropForeign(['familia_id']);

            $table->unsignedBigInteger('familia_id')->nullable()->change();

            $table->foreign('familia_id')
                ->references('id')
                ->on('familias')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pessoas', function (Blueprint $table) {
            $table->dropForeign(['familia_id']);

            $table->unsignedBigInteger('familia_id')->nullable(false)->change();

            $table->foreign('familia_id')
                ->references('id')
                ->on('familias')
                ->cascadeOnDelete();
        });
    }
};
