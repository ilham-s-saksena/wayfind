<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('landing_hero_slides', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('key')->unique();
            $table->string('eyebrow')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->string('image_alt')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('landing_hero_actions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('landing_hero_slide_id')->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->string('url');
            $table->string('variant')->default('secondary');
            $table->string('icon')->default('map');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('landing_news_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('key')->unique();
            $table->string('title');
            $table->string('category');
            $table->text('excerpt')->nullable();
            $table->string('image_path')->nullable();
            $table->string('fallback_image_path')->nullable();
            $table->string('image_alt')->nullable();
            $table->date('published_at')->nullable();
            $table->string('url')->nullable();
            $table->boolean('is_lead')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'is_lead', 'sort_order']);
        });

        Schema::create('landing_programs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('key')->unique();
            $table->string('title');
            $table->string('category');
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->string('fallback_image_path')->nullable();
            $table->string('image_alt')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('landing_schedule_days', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('key')->unique();
            $table->string('label');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('landing_schedule_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('landing_schedule_day_id')->constrained()->cascadeOnDelete();
            $table->string('time', 5);
            $table->string('title');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('landing_gallery_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('key')->unique();
            $table->string('image_path')->nullable();
            $table->string('fallback_image_path')->nullable();
            $table->string('alt')->nullable();
            $table->string('caption')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('landing_profile_facts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('key')->unique();
            $table->string('label');
            $table->string('value');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_profile_facts');
        Schema::dropIfExists('landing_gallery_items');
        Schema::dropIfExists('landing_schedule_items');
        Schema::dropIfExists('landing_schedule_days');
        Schema::dropIfExists('landing_programs');
        Schema::dropIfExists('landing_news_items');
        Schema::dropIfExists('landing_hero_actions');
        Schema::dropIfExists('landing_hero_slides');
    }
};
