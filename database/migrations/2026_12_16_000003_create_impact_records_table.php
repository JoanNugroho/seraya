<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('impact_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('request_item_id')->unique()->constrained('procurement_request_items')->cascadeOnDelete();
            $table->decimal('quantity_received', 12, 2);
            $table->decimal('quantity_reused', 12, 2)->default(0);
            $table->string('unit', 20);
            $table->text('note')->nullable();
            $table->timestamp('confirmed_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('impact_records');
    }
};
