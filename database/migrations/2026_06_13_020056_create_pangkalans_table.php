<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pangkalans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pangkalan');
            $table->string('pemilik');
            $table->text('alamat');
            $table->string('no_telp', 20);
            $table->enum('status', ['Aktif', 'Tidak Aktif'])->default('Aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pangkalans');
    }
};