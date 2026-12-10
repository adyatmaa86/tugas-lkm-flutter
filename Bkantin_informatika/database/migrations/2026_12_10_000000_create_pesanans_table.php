<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('pesanans');
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->string('kunci_idempoten')->unique();
            $table->string('nama_pembeli');
            $table->text('catatan')->nullable();
            $table->integer('total');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
