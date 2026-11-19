<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SyncsTranslations;
use App\Models\BlogPost;

final class BlogPostAdminController extends CrudController
{
    use SyncsTranslations;

    protected string $modelClass = BlogPost::class;
    protected string $route = 'admin.blog';
    protected string $title = 'Blog posts';
    protected array $columns = ['id' => 'ID', 'category_id' => 'Category', 'status' => 'Status', 'published_at' => 'Published'];
    protected array $rules = [
        'category_id' => 'nullable|integer|exists:blog_categories,id',
        'status' => 'required|in:draft,review,published,archived',
        'published_at' => 'nullable|date',
        'title_ar' => 'required|string|max:190',
        'title_en' => 'required|string|max:190',
        'slug_ar' => 'required|string|max:191',
        'slug_en' => 'required|string|max:191',
        'excerpt_ar' => 'nullable|string|max:500',
        'excerpt_en' => 'nullable|string|max:500',
        'body_ar' => 'nullable|string',
        'body_en' => 'nullable|string',
    ];
    protected array $virtualFields = ['title_ar', 'title_en', 'slug_ar', 'slug_en', 'excerpt_ar', 'excerpt_en', 'body_ar', 'body_en'];

    protected function afterSave($record, array $data, bool $created): void
    {
        $this->syncTranslations($record, $data, 'translations', ['title', 'slug', 'excerpt', 'body']);
    }
}
