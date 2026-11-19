<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('key', 60)->unique();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        Schema::create('page_translations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('page_id');
            $table->string('locale', 5);
            $table->string('title', 190);
            $table->string('slug', 191);
            $table->longText('body')->nullable();
            $table->string('seo_title', 190)->nullable();
            $table->string('seo_description', 300)->nullable();
            $table->timestamps();
            $table->unique(['page_id', 'locale']);
            $table->unique(['locale', 'slug'], 'page_translations_locale_slug_unique');
            $table->foreign('page_id')->references('id')->on('pages')->cascadeOnDelete();
        });

        Schema::create('blog_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('slug', 191)->unique();
            $table->string('name', 120);
            $table->string('name_ar', 120)->nullable();
            $table->string('status', 20)->default('active')->index();
            $table->timestamps();
            $table->foreign('parent_id')->references('id')->on('blog_categories')->restrictOnDelete();
        });

        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('author_id')->nullable();
            $table->unsignedBigInteger('cover_media_id')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->foreign('category_id')->references('id')->on('blog_categories')->restrictOnDelete();
            $table->foreign('author_id')->references('id')->on('users')->restrictOnDelete();
        });

        Schema::create('blog_post_translations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('post_id');
            $table->string('locale', 5);
            $table->string('title', 190);
            $table->string('slug', 191);
            $table->string('excerpt', 500)->nullable();
            $table->longText('body')->nullable();
            $table->string('seo_title', 190)->nullable();
            $table->string('seo_description', 300)->nullable();
            $table->timestamps();
            $table->unique(['post_id', 'locale']);
            $table->unique(['locale', 'slug'], 'blog_post_translations_locale_slug_unique');
            $table->foreign('post_id')->references('id')->on('blog_posts')->cascadeOnDelete();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('category', 60)->default('general')->index();
            $table->string('status', 20)->default('active')->index();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('faq_translations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('faq_id');
            $table->string('locale', 5);
            $table->text('question');
            $table->longText('answer');
            $table->timestamps();
            $table->unique(['faq_id', 'locale']);
            $table->foreign('faq_id')->references('id')->on('faqs')->cascadeOnDelete();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('email', 150)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('subject', 190)->nullable();
            $table->longText('message');
            $table->string('status', 20)->default('new')->index();
            $table->unsignedBigInteger('assigned_to')->nullable();
            $table->string('locale', 5)->default('ar');
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->unsignedBigInteger('booking_id')->nullable();
            $table->unsignedTinyInteger('rating');
            $table->longText('body')->nullable();
            $table->string('status', 20)->default('pending')->index();
            $table->unsignedBigInteger('moderated_by')->nullable();
            $table->timestamps();
            $table->foreign('customer_id')->references('id')->on('customers')->restrictOnDelete();
            $table->foreign('booking_id')->references('id')->on('bookings')->restrictOnDelete();
        });

        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('discount_type', 20); // fixed | percent
            $table->decimal('value', 19, 4);
            $table->timestamp('valid_from')->nullable();
            $table->timestamp('valid_to')->nullable();
            $table->unsignedInteger('usage_limit')->nullable();
            $table->json('scope')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('coupon_redemptions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('coupon_id');
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->unsignedBigInteger('booking_id')->nullable();
            $table->decimal('discount', 19, 4);
            $table->timestamps();
            $table->unique(['coupon_id', 'booking_id'], 'coupon_redemptions_unique');
            $table->foreign('coupon_id')->references('id')->on('coupons')->restrictOnDelete();
            $table->foreign('customer_id')->references('id')->on('customers')->restrictOnDelete();
            $table->foreign('booking_id')->references('id')->on('bookings')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        foreach ([
            'coupon_redemptions', 'coupons', 'reviews', 'contact_messages', 'faq_translations', 'faqs',
            'blog_post_translations', 'blog_posts', 'blog_categories', 'page_translations', 'pages',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
