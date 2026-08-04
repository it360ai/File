<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appearance_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('key', 30)->default('default')->unique();
            $table->string('site_name')->default('IT360AI');
            $table->text('site_description_ar')->nullable();
            $table->text('site_description_en')->nullable();
            $table->string('logo_light')->nullable();
            $table->string('logo_dark')->nullable();
            $table->string('favicon')->nullable();
            $table->string('primary_color', 20)->default('#4f46e5');
            $table->string('accent_color', 20)->default('#06b6d4');
            $table->string('default_appearance', 20)->default('system');
            $table->unsignedSmallInteger('container_width')->default(1280);
            $table->unsignedTinyInteger('border_radius')->default(18);
            $table->boolean('header_enabled')->default(true);
            $table->boolean('header_sticky')->default(true);
            $table->boolean('header_show_logo')->default(true);
            $table->boolean('header_show_nav')->default(true);
            $table->boolean('header_show_account')->default(true);
            $table->boolean('header_show_language_switcher')->default(true);
            $table->boolean('header_show_appearance_switcher')->default(true);
            $table->boolean('footer_enabled')->default(true);
            $table->text('footer_description_ar')->nullable();
            $table->text('footer_description_en')->nullable();
            $table->string('footer_copyright_ar')->nullable();
            $table->string('footer_copyright_en')->nullable();
            $table->boolean('footer_show_language')->default(true);
            $table->boolean('footer_show_appearance')->default(true);
            $table->json('social_links')->nullable();
            $table->timestamps();
        });

        Schema::create('public_navigations', function (Blueprint $table): void {
            $table->id();
            $table->string('title_ar');
            $table->string('title_en');
            $table->string('location', 20)->default('header')->index();
            $table->string('url_type', 30)->default('internal_path');
            $table->string('route_name')->nullable();
            $table->string('url_value')->nullable();
            $table->string('icon', 100)->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('public_navigations')->nullOnDelete();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->boolean('is_enabled')->default(true)->index();
            $table->boolean('show_for_guests')->default(true);
            $table->boolean('show_for_users')->default(true);
            $table->boolean('open_in_new_tab')->default(false);
            $table->string('required_permission', 160)->nullable()->index();
            $table->timestamps();
        });

        Schema::create('homepage_sections', function (Blueprint $table): void {
            $table->id();
            $table->string('key', 80)->unique();
            $table->string('type', 30)->default('content');
            $table->string('title_ar')->nullable();
            $table->string('title_en')->nullable();
            $table->text('description_ar')->nullable();
            $table->text('description_en')->nullable();
            $table->string('action_label_ar')->nullable();
            $table->string('action_label_en')->nullable();
            $table->string('action_url')->nullable();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->boolean('is_enabled')->default(true)->index();
            $table->json('settings')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homepage_sections');
        Schema::dropIfExists('public_navigations');
        Schema::dropIfExists('appearance_settings');
    }
};
