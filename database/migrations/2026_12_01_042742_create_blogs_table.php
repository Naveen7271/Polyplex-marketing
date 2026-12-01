<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('author')->default('Rahul Sharma');
            $table->string('published_date')->nullable();
            $table->string('read_time')->nullable();
            $table->text('excerpt')->nullable();
            $table->string('image')->nullable();
            $table->string('card_image')->nullable();
            $table->string('image_alt')->nullable();
            $table->json('tags')->nullable();
            $table->unsignedInteger('likes_count')->default(0);
            $table->json('intro')->nullable();
            $table->json('sections')->nullable();
            $table->json('faqs')->nullable();
            $table->json('conclusion')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
