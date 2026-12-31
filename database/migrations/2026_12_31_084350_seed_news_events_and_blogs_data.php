<?php

use App\Models\Blog;
use App\Models\NewsEvent;
use Database\Seeders\BlogSeeder;
use Database\Seeders\NewsEventSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        if (Schema::hasTable('blogs') && Blog::query()->doesntExist()) {
            (new BlogSeeder)->run();
        }

        if (Schema::hasTable('news_events') && NewsEvent::query()->doesntExist()) {
            (new NewsEventSeeder)->run();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Intentionally left empty to avoid deleting CMS-managed content on rollback.
    }
};
