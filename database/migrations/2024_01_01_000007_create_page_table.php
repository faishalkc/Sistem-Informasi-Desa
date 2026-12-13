<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('page')) {
            Schema::create('page', function (Blueprint $table) {
                $table->increments('id');
                $table->string('title', 100)->nullable();
                $table->longText('content')->nullable();
                $table->dateTime('time')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (app()->environment('testing')) {
            Schema::dropIfExists('page');
        }
    }
};
