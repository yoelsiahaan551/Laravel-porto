<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('subtitle');
            $table->string('category')->index(); // 'roblox' or 'web'
            $table->string('badge');
            $table->text('description');
            $table->text('challenge');
            $table->text('solution');
            $table->string('image')->nullable();
            $table->string('preview_type')->default('image'); // 'image', 'dashboard', 'commerce', 'api'
            $table->json('metrics');
            $table->json('tech_stack');
            $table->string('live_url')->nullable();
            $table->string('secondary_url')->nullable();
            $table->boolean('featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
