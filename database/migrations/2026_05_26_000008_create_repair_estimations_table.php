<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Repair estimations generated from AI diagnostic analysis.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repair_estimations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('diagnostic_id')->constrained()->cascadeOnDelete();
            $table->text('possible_causes');
            $table->enum('difficulty', ['easy', 'medium', 'hard']);
            $table->decimal('price_min', 10, 2);
            $table->decimal('price_max', 10, 2);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repair_estimations');
    }
};
