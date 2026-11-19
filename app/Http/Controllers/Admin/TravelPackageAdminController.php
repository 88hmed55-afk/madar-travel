<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SyncsTranslations;
use App\Models\TravelPackage;

final class TravelPackageAdminController extends CrudController
{
    use SyncsTranslations;

    protected string $modelClass = TravelPackage::class;
    protected string $route = 'admin.packages';
    protected string $title = 'Travel packages';
    protected string $permission = 'manage.content';
    protected array $searchable = ['code'];
    protected array $filters = ['status' => ['draft' => 'Draft', 'review' => 'Review', 'published' => 'Published', 'archived' => 'Archived']];
    protected array $columns = ['id' => 'ID', 'code' => 'Code', 'status' => 'Status', 'duration_days' => 'Days', 'created_at' => 'Created'];
    protected array $rules = [
        'code' => 'required|string|max:40|unique:travel_packages,code',
        'destination_id' => 'required|integer|exists:destinations,id',
        'cancellation_policy_id' => 'nullable|integer|exists:cancellation_policies,id',
        'status' => 'required|in:draft,review,published,archived',
        'duration_days' => 'required|integer|min:1|max:365',
        'duration_nights' => 'nullable|integer|min:0|max:365',
        'meeting_point' => 'nullable|string|max:300',
        'is_featured' => 'boolean',
        'title_ar' => 'required|string|max:190',
        'title_en' => 'required|string|max:190',
        'slug_ar' => 'required|string|max:191',
        'slug_en' => 'required|string|max:191',
        'summary_ar' => 'nullable|string|max:500',
        'summary_en' => 'nullable|string|max:500',
        'description_ar' => 'nullable|string',
        'description_en' => 'nullable|string',
    ];
    protected array $virtualFields = ['title_ar', 'title_en', 'slug_ar', 'slug_en', 'summary_ar', 'summary_en', 'description_ar', 'description_en'];

    protected function afterSave($record, array $data, bool $created): void
    {
        $this->syncTranslations($record, $data, 'translations', ['title', 'slug', 'summary', 'description']);
    }
}
