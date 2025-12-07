<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rumahsakit', function (Blueprint $table) {
            $table->id(); 
            $table->string('nama');
            $table->string('alamat');
            $table->string('email')->unique();
            $table->string('telepon', 12);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rumahsakit');
    }
};
