<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('frames', function (Blueprint $table) {
            // Posisi area foto dalam PERSEN dari ukuran gambar: [{"x":8,"y":6,"w":84,"h":19}, ...]
            $table->json('slots')->nullable()->after('image_path');

            // Ukuran asli gambar (piksel), diisi otomatis saat upload
            $table->unsignedInteger('width')->nullable()->after('slots');
            $table->unsignedInteger('height')->nullable()->after('width');

            // 'over'  = gambar frame di ATAS foto (lubang foto transparan)
            // 'under' = gambar frame di BAWAH foto
            $table->string('layer', 10)->default('over')->after('height');
        });
    }

    public function down(): void
    {
        Schema::table('frames', function (Blueprint $table) {
            $table->dropColumn(['slots', 'width', 'height', 'layer']);
        });
    }
};