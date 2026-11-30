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
        if (!Schema::hasTable('product_application_category_items')) {
            Schema::create('product_application_category_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_application_category_id')
                    ->constrained('product_application_categories')
                    ->cascadeOnDelete();
                $table->string('title');
                $table->string('slug');
                $table->string('image')->nullable();
                $table->string('alt')->nullable();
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
        Schema::dropIfExists('product_application_category_items');
    }
};
