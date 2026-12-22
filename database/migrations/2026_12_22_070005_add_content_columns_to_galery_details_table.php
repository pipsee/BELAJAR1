<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('galery_details', function (Blueprint $table) {
            $table->foreignId('galery_id')
                ->nullable()
                ->constrained('galeries')
                ->nullOnDelete();
            $table->string('file_path')->nullable();
            $table->string('caption')->nullable();
            $table->integer('urutan')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('galery_details', function (Blueprint $table) {
            $table->dropConstrainedForeignId('galery_id');
            $table->dropColumn(['file_path', 'caption', 'urutan']);
        });
    }
};
