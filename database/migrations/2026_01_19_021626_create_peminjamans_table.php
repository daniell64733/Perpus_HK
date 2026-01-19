<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjamans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('anggota_id')
                  ->constrained('anggotas')
                  ->cascadeOnDelete();

            $table->date('tanggal_pinjam');

            // nullable karena saat dipinjam belum dikembalikan
            $table->dateTime('tanggal_kembali')->nullable()->default(null);

            // status fleksibel (dipinjam | kembali | terlambat)
            $table->string('status')->default('dipinjam');

            // denda default 0
            $table->integer('denda')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjamans');
    }
};
