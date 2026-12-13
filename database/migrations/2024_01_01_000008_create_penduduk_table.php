<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('penduduk')) {
            Schema::create('penduduk', function (Blueprint $table) {
                $table->increments('id');
                $table->string('jenis_kelamin', 10);
                $table->string('tingkat_pendidikan', 50);
                $table->integer('jumlah');
            });
        }
    }

    public function down(): void
    {
        if (app()->environment('testing')) {
            Schema::dropIfExists('penduduk');
        }
    }
};
