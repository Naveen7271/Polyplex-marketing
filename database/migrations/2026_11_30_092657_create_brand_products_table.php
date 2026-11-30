<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('brand_products')) {
            Schema::create('brand_products', function (Blueprint $table) {
                $table->id();
                $table->foreignId('brand_id')->constrained()->cascadeOnDelete();
                $table->foreignId('brand_product_category_id')
                    ->nullable()
                    ->constrained('brand_product_categories')
                    ->cascadeOnDelete();
                $table->string('name');
                $table->string('order_code')->nullable();
                $table->json('tags')->nullable();
                $table->string('headline')->nullable();
                $table->text('description')->nullable();
                $table->json('features')->nullable();
                $table->json('specifications')->nullable();
                $table->json('compatibility_notes')->nullable();
                $table->json('durability_notes')->nullable();
                $table->string('literature_url')->nullable();
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brand_products');
    }
};
