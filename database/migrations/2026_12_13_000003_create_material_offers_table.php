<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('category_id')->constrained('material_categories')->restrictOnDelete();
            $table->string('title', 150);
            $table->text('description')->nullable();
            $table->string('thickness', 20); // App\Enums\Thickness
            $table->decimal('length', 10, 2)->nullable(); // cm
            $table->decimal('width', 10, 2)->nullable(); // cm
            $table->decimal('quantity_available', 12, 2);
            $table->string('unit', 20); // App\Enums\Unit
            $table->string('condition', 20); // App\Enums\MaterialCondition
            $table->string('color', 50)->nullable();
            $table->string('pattern', 50)->nullable();
            $table->decimal('price', 12, 2)->nullable(); // per satuan
            $table->string('location', 100);
            $table->string('status', 20)->default('active'); // App\Enums\OfferStatus

            $table->index(['status', 'unit', 'category_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_offers');
    }
};
