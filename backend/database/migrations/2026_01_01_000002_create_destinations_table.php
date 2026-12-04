<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('price_category_id')
                ->constrained('price_categories')
                ->cascadeOnDelete();
            $table->string('name', 100)->unique();
            $table->string('slug', 100)->unique();
            $table->string('iso_code', 10);
            $table->text('description');
            $table->string('notes')->nullable();
            $table->string('flag');
            $table->string('image');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('destinations');
    }
};
