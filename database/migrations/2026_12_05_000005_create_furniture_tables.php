<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('furniture_categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name_en');
            $table->string('name_sw');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('furniture_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('furniture_category_id')->constrained('furniture_categories')->restrictOnDelete();
            $table->string('name_en');
            $table->string('name_sw')->nullable();
            $table->text('description_en')->nullable();
            $table->text('description_sw')->nullable();
            $table->unsignedSmallInteger('width_mm')->nullable();
            $table->unsignedSmallInteger('depth_mm')->nullable();
            $table->unsignedSmallInteger('height_mm')->nullable();
            $table->string('materials_en')->nullable();
            $table->string('materials_sw')->nullable();
            $table->string('availability', 24)->default('made_to_order'); // ready_made, made_to_order
            $table->decimal('indicative_price', 12, 2)->nullable();
            $table->boolean('quotation_only')->default(true);
            $table->boolean('is_published')->default(false)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('furniture_products');
        Schema::dropIfExists('furniture_categories');
    }
};
