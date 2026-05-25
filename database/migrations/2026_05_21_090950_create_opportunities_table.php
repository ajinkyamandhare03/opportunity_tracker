<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opportunities', function (Blueprint $table) {
            $table->id();
            $table->string('title');

            // Core Pipeline Tracking: feed_design, budget_approval, tender_floating, bidding, win, lost, cancelled
            $table->string('status')->default('feed_design');

            // Stage 1: Feed Design
            $table->text('consultant_details')->nullable();

            // Stage 4: Bidding
            $table->json('competing_bidders')->nullable();
            $table->string('bid_status')->nullable();

            // Outcome: Win
            $table->string('winner_name')->nullable();
            $table->decimal('order_value', 15, 2)->nullable();

            // Outcome: Lost / Cancelled
            $table->text('reason_for_loss')->nullable();
            $table->boolean('ai_reanalysed')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opportunities');
    }
};
