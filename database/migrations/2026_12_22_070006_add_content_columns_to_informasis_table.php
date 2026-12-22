<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('informasis', function (Blueprint $table) {
            $table->string('judul')->nullable();
            $table->string('slug')->nullable()->unique();
            $table->text('isi')->nullable();
            $table->string('gambar_path')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('informasis', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn([
                'judul',
                'slug',
                'isi',
                'gambar_path',
                'is_published',
                'published_at',
            ]);
        });
    }
};
