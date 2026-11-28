<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('landing_settings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('site_title');
            $table->string('logo_path');
            $table->string('fallback_image_path');
            $table->string('footer_statement')->nullable();
            $table->text('footer_service_description')->nullable();
            $table->string('footer_copyright_name')->nullable();
            $table->string('footer_information_label')->nullable();
            $table->string('footer_contact_href')->nullable();
            $table->string('footer_privacy_href')->nullable();
            $table->string('footer_sitemap_href')->nullable();
            $table->timestamps();
        });

        Schema::create('landing_labels', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('key')->unique();
            $table->string('label');
            $table->string('group')->default('general');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('landing_navigation_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('key')->unique();
            $table->string('label');
            $table->string('url');
            $table->string('group')->default('main');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['group', 'sort_order']);
        });

        Schema::create('landing_social_links', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('platform')->unique();
            $table->string('label');
            $table->string('url');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('landing_sections', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('key')->unique();
            $table->string('eyebrow')->nullable();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('more_label')->nullable();
            $table->string('more_href')->nullable();
            $table->string('empty_title')->nullable();
            $table->text('empty_message')->nullable();
            $table->json('meta')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_sections');
        Schema::dropIfExists('landing_social_links');
        Schema::dropIfExists('landing_navigation_items');
        Schema::dropIfExists('landing_labels');
        Schema::dropIfExists('landing_settings');
    }
};
