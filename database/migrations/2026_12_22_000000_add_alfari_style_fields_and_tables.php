<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table): void {
            $table->string('brand_name')->nullable()->after('name');
            $table->string('tiktok')->nullable()->after('instagram');
            $table->string('spotify_url')->nullable()->after('tiktok');
        });

        Schema::create('contact_messages', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100);
            $table->string('email', 255);
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });

        Schema::create('comments', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 50);
            $table->string('message', 500);
            $table->string('avatar')->nullable();
            $table->unsignedInteger('likes_count')->default(0);
            $table->boolean('admin_liked')->default(false);
            $table->timestamps();
        });

        Schema::create('comment_likes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('comment_id')->constrained()->cascadeOnDelete();
            $table->string('session_token', 64);
            $table->timestamps();
            $table->unique(['comment_id', 'session_token']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comment_likes');
        Schema::dropIfExists('comments');
        Schema::dropIfExists('contact_messages');

        Schema::table('profiles', function (Blueprint $table): void {
            $table->dropColumn(['brand_name', 'tiktok', 'spotify_url']);
        });
    }
};
