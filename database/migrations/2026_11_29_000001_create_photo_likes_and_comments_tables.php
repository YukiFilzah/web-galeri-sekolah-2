<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('photo_likes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('photo_id')->constrained()->cascadeOnDelete();
            $t->string('visitor_token', 64);
            $t->timestamps();
            $t->unique(['photo_id', 'visitor_token']);
        });

        Schema::create('photo_comments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('photo_id')->constrained()->cascadeOnDelete();
            $t->string('name', 60);
            $t->text('body');
            $t->boolean('is_approved')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photo_comments');
        Schema::dropIfExists('photo_likes');
    }
};
