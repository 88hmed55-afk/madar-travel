<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SyncsTranslations;
use App\Models\Faq;

final class FaqAdminController extends CrudController
{
    use SyncsTranslations;

    protected string $modelClass = Faq::class;
    protected string $route = 'admin.faqs';
    protected string $title = 'FAQ';
    protected array $columns = ['id' => 'ID', 'category' => 'Category', 'status' => 'Status', 'sort_order' => 'Order'];
    protected array $rules = [
        'category' => 'required|string|max:60',
        'status' => 'required|in:active,inactive',
        'sort_order' => 'nullable|integer|min:0',
        'question_ar' => 'required|string|max:1000',
        'question_en' => 'required|string|max:1000',
        'answer_ar' => 'required|string',
        'answer_en' => 'required|string',
    ];
    protected array $virtualFields = ['question_ar', 'question_en', 'answer_ar', 'answer_en'];

    protected function afterSave($record, array $data, bool $created): void
    {
        $this->syncTranslations($record, $data, 'translations', ['question', 'answer']);
    }
}
