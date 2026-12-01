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
        Schema::create('contact_enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('company')->nullable();
            $table->string('email');
            $table->string('phone', 50);
            $table->string('city', 120);
            $table->string('state', 120);
            $table->string('country', 120);
            $table->string('nature_of_enquiry', 120);
            $table->string('product_category')->nullable();
            $table->string('printing_technology')->nullable();
            $table->string('application_requirement', 500);
            $table->text('message')->nullable();
            $table->boolean('privacy_agreed')->default(true);
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_enquiries');
    }
};
