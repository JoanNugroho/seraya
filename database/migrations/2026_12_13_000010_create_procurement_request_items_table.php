<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('procurement_request_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('request_id')->constrained('procurement_requests')->cascadeOnDelete();
            $table->foreignId('offer_id')->constrained('material_offers')->restrictOnDelete();
            $table->foreignId('provider_id')->constrained('users')->restrictOnDelete();
            $table->decimal('requested_quantity', 12, 2);
            $table->string('unit', 20);
            $table->decimal('agreed_price', 12, 2)->nullable(); // per satuan
            $table->string('provider_status', 20)->default('pending'); // App\Enums\ProviderItemStatus
            $table->text('provider_note')->nullable();
            $table->timestamp('responded_at')->nullable();

            $table->index(['provider_id', 'provider_status']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('procurement_request_items');
    }
};
