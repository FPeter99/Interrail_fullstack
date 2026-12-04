<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('passes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('price_category_id')
                ->constrained('price_categories')
                ->cascadeOnDelete();
            $table->enum('validity_type', ['flex', 'continuous']);
            $table->unsignedSmallInteger('travel_days');
            $table->unsignedTinyInteger('validity_months')->nullable();
            $table->unsignedTinyInteger('travel_class');
            $table->enum('age_group', ['adult', 'youth', 'senior', 'twin']);
            $table->unsignedInteger('price');
            $table->timestamps();

            $table->unique(
                ['price_category_id', 'validity_type', 'travel_days', 'validity_months', 'travel_class', 'age_group'],
                'passes_unique_variant'
            );
            $table->index(['price_category_id', 'age_group', 'travel_class'], 'passes_filter_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('passes');
    }
};
