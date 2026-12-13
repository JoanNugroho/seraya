<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_needs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('material_categories')->nullOnDelete();
            $table->string('title', 150);
            $table->decimal('required_quantity', 12, 2);
            $table->string('unit', 20); // App\Enums\Unit
            $table->json('required_attributes')->nullable(); // syarat wajib
            $table->json('preferred_attributes')->nullable(); // preferensi
            $table->string('status', 20)->default('open')->index(); // App\Enums\NeedStatus
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_needs');
    }
};
