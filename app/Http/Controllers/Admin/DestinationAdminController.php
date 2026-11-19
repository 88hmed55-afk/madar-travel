<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SyncsTranslations;
use App\Models\Destination;

final class DestinationAdminController extends CrudController
{
    use SyncsTranslations;

    protected string $modelClass = Destination::class;
    protected string $route = 'admin.destinations';
    protected string $title = 'Destinations';
    protected string $permission = 'manage.content';
    protected array $searchable = ['slug'];
    protected array $filters = ['status' => ['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived']];
    protected array $columns = ['id' => 'ID', 'slug' => 'Slug', 'status' => 'Status', 'is_featured' => 'Featured', 'created_at' => 'Created'];
    protected array $rules = [
        'city_id' => 'required|integer|exists:cities,id',
        'slug' => 'required|string|max:191|unique:destinations,slug',
        'status' => 'required|in:draft,review,published,archived',
        'is_featured' => 'boolean',
        'sort_order' => 'nullable|integer|min:0',
        'title_ar' => 'required|string|max:190',
        'title_en' => 'required|string|max:190',
        'summary_ar' => 'nullable|string|max:500',
        'summary_en' => 'nullable|string|max:500',
        'body_ar' => 'nullable|string',
        'body_en' => 'nullable|string',
    ];
    protected array $virtualFields = ['title_ar', 'title_en', 'summary_ar', 'summary_en', 'body_ar', 'body_en'];
    protected array $fieldLabels = ['city_id' => 'City ID', 'slug' => 'Slug (stable URL)'];

    protected function afterSave($record, array $data, bool $created): void
    {
        $this->syncTranslations($record, $data, 'translations', ['title', 'summary', 'body']);
    }
}
