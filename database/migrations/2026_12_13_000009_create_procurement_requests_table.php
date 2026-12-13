<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('procurement_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('buyer_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('need_id')->constrained('material_needs')->restrictOnDelete();
            $table->foreignId('bundle_id')->nullable()->constrained('match_bundles')->nullOnDelete();
            $table->string('status', 30)->default('pending')->index(); // App\Enums\ProcurementStatus
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('procurement_requests');
    }
};
