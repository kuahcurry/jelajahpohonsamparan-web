<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('trees', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lokal');
            $table->string('slug')->unique(); // Added for professional URLs
            $table->string('nama_ilmiah')->nullable();
            $table->string('famili')->nullable();
            $table->text('deskripsi')->nullable();
            $table->text('asal')->nullable();
            $table->text('habitat')->nullable();
            $table->text('persebaran')->nullable();
            $table->text('manfaat')->nullable();
            $table->text('budidaya')->nullable();
            $table->string('foto')->nullable();
            $table->text('kelebihan')->nullable();
            $table->text('kekurangan')->nullable();
            $table->string('qr_code')->unique()->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trees');
    }
};
