<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('linmas')) {
            Schema::create('linmas', function (Blueprint $table) {
                $table->increments('id');
                $table->string('name', 255);
                $table->string('file_name', 255);
                $table->string('file_path', 255);
                $table->date('time')->nullable();
                $table->string('jabatan', 50)->nullable();
            });
        }
    }

    public function down(): void
    {
        if (app()->environment('testing')) {
            Schema::dropIfExists('linmas');
        }
    }
};
