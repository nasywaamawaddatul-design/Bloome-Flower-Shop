<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->text('deskripsi')->nullable()->after('judul');
            $table->unsignedBigInteger('harga')->default(0)->after('deskripsi');
        });
    }

    public function down(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->dropColumn(['deskripsi', 'harga']);
        });
    }
};
