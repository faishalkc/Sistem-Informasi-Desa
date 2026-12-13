<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('post')) {
            Schema::create('post', function (Blueprint $table) {
                $table->increments('id');
                $table->string('title', 100)->nullable();
                $table->longText('content')->nullable();
                $table->string('category', 20)->nullable();
                $table->string('image', 255)->default('');
                $table->date('time')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (app()->environment('testing')) {
            Schema::dropIfExists('post');
        }
    }
};
