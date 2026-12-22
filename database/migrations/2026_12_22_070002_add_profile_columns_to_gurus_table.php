<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gurus', function (Blueprint $table) {
            $table->string('nama')->nullable();
            $table->string('nip')->nullable()->unique();
            $table->string('jenis_kelamin', 20)->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->text('alamat')->nullable();
            $table->string('no_telepon', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('jabatan')->nullable();
            $table->string('foto_path')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('gurus', function (Blueprint $table) {
            $table->dropUnique(['nip']);
            $table->dropColumn([
                'nama',
                'nip',
                'jenis_kelamin',
                'tempat_lahir',
                'tanggal_lahir',
                'alamat',
                'no_telepon',
                'email',
                'jabatan',
                'foto_path',
            ]);
        });
    }
};
