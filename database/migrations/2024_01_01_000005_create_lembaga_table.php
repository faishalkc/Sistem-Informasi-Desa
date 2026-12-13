<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('lembaga')) {
            Schema::create('lembaga', function (Blueprint $table) {
                $table->increments('id');
                $table->string('kantor', 255)->nullable();
                $table->string('singkatan', 255)->nullable();
                $table->string('alamat', 255)->nullable();
                $table->string('logo', 255)->nullable();
            });
        }
    }

    public function down(): void
    {
        if (app()->environment('testing')) {
            Schema::dropIfExists('lembaga');
        }
    }
};
