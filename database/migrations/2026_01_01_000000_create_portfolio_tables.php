<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            foreach (['headline', 'location', 'email', 'phone', 'github', 'linkedin', 'instagram', 'photo'] as $c) {
                $t->string($c)->nullable();
            }
            $t->text('bio')->nullable();
            $t->text('about')->nullable();
            $t->timestamps();
        });

        Schema::create('items', function (Blueprint $t) {
            $t->id();
            $t->string('type')->index();
            $t->string('title');
            foreach (['subtitle', 'period', 'link', 'file'] as $c) {
                $t->string($c)->nullable();
            }
            $t->text('description')->nullable();
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
        Schema::dropIfExists('profiles');
    }
};
