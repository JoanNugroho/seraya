<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_bundles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('matching_run_id')->constrained('matching_runs')->cascadeOnDelete();
            $table->unsignedTinyInteger('rank');
            $table->decimal('total_quantity', 12, 2);
            $table->decimal('fulfillment_ratio', 5, 4); // 0..1
            $table->decimal('estimated_total_cost', 14, 2)->nullable();
            $table->decimal('compatibility_score', 5, 2); // 0..100
            $table->decimal('final_score', 5, 2); // 0..100
            $table->unsignedTinyInteger('provider_count');
            $table->json('score_breakdown');
            $table->json('explanation'); // alasan yang mudah dibaca pengguna
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_bundles');
    }
};
