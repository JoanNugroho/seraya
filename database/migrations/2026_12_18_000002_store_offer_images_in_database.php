<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Foto penawaran disimpan di database (base64), sama seperti need_photos.
 * Alasannya: di Vercel disk hanya /tmp sementara, jadi file di disk public hilang
 * dan URL /storage/... tidak pernah tersaji. file_path tetap ada untuk foto lama.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('material_offer_images', function (Blueprint $table) {
            $table->string('file_path')->nullable()->change();
            $table->string('mime', 32)->nullable()->after('file_path');
            $table->mediumText('content')->nullable()->after('mime');
        });
    }

    public function down(): void
    {
        Schema::table('material_offer_images', function (Blueprint $table) {
            $table->dropColumn(['mime', 'content']);
        });
    }
};
