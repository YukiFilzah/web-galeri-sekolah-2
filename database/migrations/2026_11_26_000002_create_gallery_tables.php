<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->timestamps();
        });

        Schema::create('albums', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->text('description')->nullable();
            $t->string('cover')->nullable();
            $t->date('event_date')->nullable();
            $t->timestamps();
        });

        Schema::create('photos', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->text('description')->nullable();
            $t->string('image');
            $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('album_id')->nullable()->constrained()->nullOnDelete();
            $t->date('taken_at')->nullable();
            $t->boolean('allow_download')->default(false);
            $t->timestamps();
        });

        Schema::create('videos', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->text('description')->nullable();
            $t->string('youtube_url');
            $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('news', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->longText('body');
            $t->string('image')->nullable();
            $t->date('published_at')->nullable();
            $t->timestamps();
        });

        Schema::create('banners', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('subtitle')->nullable();
            $t->string('image');
            $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->string('key')->primary();
            $t->text('value')->nullable();
        });

        Schema::create('activity_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('action');
            $t->string('description');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['activity_logs', 'settings', 'banners', 'news', 'videos', 'photos', 'albums', 'categories'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
