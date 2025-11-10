<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('assets')) {
            Schema::create('assets', function (Blueprint $table) {
                $table->id();
                $table->string('kode_asset')->unique();
                $table->string('nama_asset');
                $table->text('deskripsi')->nullable();
                $table->string('kategori');
                $table->string('foto')->nullable();
                $table->enum('status', ['tersedia', 'dipinjam', 'rusak', 'maintenance'])->default('tersedia');
                $table->string('lokasi')->nullable();
                $table->text('spesifikasi')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('assets');
    }
};