
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prediksi', function (Blueprint $table) {
            $table->string('id', 10)->primary();
            $table->string('menu_id', 10);
            $table->date('tanggal');
            $table->unsignedInteger('jumlah_prediksi');
            $table->timestamps();

            $table->foreign('menu_id')
                ->references('id')
                ->on('menus')
                ->cascadeOnDelete();

            // Satu prediksi per menu per tanggal.
            $table->unique(['menu_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prediksi');
    }
};
