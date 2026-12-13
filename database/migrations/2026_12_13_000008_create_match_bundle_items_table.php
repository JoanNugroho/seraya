<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_bundle_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bundle_id')->constrained('match_bundles')->cascadeOnDelete();
            $table->foreignId('offer_id')->constrained('material_offers')->restrictOnDelete();
            $table->decimal('allocated_quantity', 12, 2);
            $table->string('unit', 20);
            $table->decimal('item_score', 5, 2); // 0..100
            $table->json('score_breakdown')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_bundle_items');
    }
};
