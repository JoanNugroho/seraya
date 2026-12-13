<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matching_runs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('need_id')->constrained('material_needs')->cascadeOnDelete();
            $table->uuid('run_id')->unique();
            $table->json('matching_parameters'); // snapshot config + kebutuhan saat dijalankan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matching_runs');
    }
};
