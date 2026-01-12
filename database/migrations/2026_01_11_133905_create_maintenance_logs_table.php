<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_logs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_alat');
            $table->enum('jenis_pemeliharaan', ['Preventif', 'Korektif']);
            $table->date('tanggal_perawatan');
            $table->text('komponen_diperiksa');
            $table->text('tindakan_perbaikan')->nullable();
            $table->string('suku_cadang_diganti')->nullable();
            $table->string('pelaksana');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_logs');
    }
};
