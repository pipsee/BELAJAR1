<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('organisasis', function (Blueprint $table) {
            $table->string('nama_organisasi')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('nama_ketua')->nullable();
            $table->date('periode_mulai')->nullable();
            $table->date('periode_selesai')->nullable();
            $table->string('logo_path')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('organisasis', function (Blueprint $table) {
            $table->dropColumn([
                'nama_organisasi',
                'deskripsi',
                'nama_ketua',
                'periode_mulai',
                'periode_selesai',
                'logo_path',
            ]);
        });
    }
};
