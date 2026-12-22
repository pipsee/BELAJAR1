<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('murids', function (Blueprint $table) {
            $table->string('nisn')->nullable()->unique();
            $table->string('nama')->nullable();
            $table->string('kelas')->nullable();
            $table->string('jenis_kelamin', 20)->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->text('alamat')->nullable();
            $table->string('nama_orang_tua')->nullable();
            $table->string('no_telepon', 30)->nullable();
            $table->string('foto_path')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('murids', function (Blueprint $table) {
            $table->dropUnique(['nisn']);
            $table->dropColumn([
                'nisn',
                'nama',
                'kelas',
                'jenis_kelamin',
                'tempat_lahir',
                'tanggal_lahir',
                'alamat',
                'nama_orang_tua',
                'no_telepon',
                'foto_path',
            ]);
        });
    }
};
