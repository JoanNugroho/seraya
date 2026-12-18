<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('need_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_need_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('slot');
            $table->string('mime', 32);
            $table->mediumText('content');
            $table->unique(['material_need_id', 'slot']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('need_photos');
    }
};
