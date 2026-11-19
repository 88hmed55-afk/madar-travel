<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SyncsTranslations;
use App\Models\Page;

final class PageAdminController extends CrudController
{
    use SyncsTranslations;

    protected string $modelClass = Page::class;
    protected string $route = 'admin.pages';
    protected string $title = 'CMS pages';
    protected array $columns = ['id' => 'ID', 'key' => 'Key', 'status' => 'Status', 'published_at' => 'Published'];
    protected array $rules = [
        'key' => 'required|string|max:60|unique:pages,key',
        'status' => 'required|in:draft,review,published,archived',
        'published_at' => 'nullable|date',
        'title_ar' => 'required|string|max:190',
        'title_en' => 'required|string|max:190',
        'slug_ar' => 'required|string|max:191',
        'slug_en' => 'required|string|max:191',
        'body_ar' => 'nullable|string',
        'body_en' => 'nullable|string',
        'seo_title_ar' => 'nullable|string|max:190',
        'seo_title_en' => 'nullable|string|max:190',
        'seo_description_ar' => 'nullable|string|max:300',
        'seo_description_en' => 'nullable|string|max:300',
    ];
    protected array $virtualFields = ['title_ar', 'title_en', 'slug_ar', 'slug_en', 'body_ar', 'body_en', 'seo_title_ar', 'seo_title_en', 'seo_description_ar', 'seo_description_en'];

    protected function afterSave($record, array $data, bool $created): void
    {
        $this->syncTranslations($record, $data, 'translations', ['title', 'slug', 'body', 'seo_title', 'seo_description']);
    }
}
