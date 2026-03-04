<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bundles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('network_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->unsignedInteger('size_mb');
            $table->unsignedSmallInteger('validity_days');
            $table->decimal('retail_price', 14, 2);
            $table->decimal('agent_price', 14, 2);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->index(['network_id', 'is_active']);
            $table->index(['network_id', 'retail_price']);
            $table->index(['network_id', 'agent_price']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bundles');
    }
};
