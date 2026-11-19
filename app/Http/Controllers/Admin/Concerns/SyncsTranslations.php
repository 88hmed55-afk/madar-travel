<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Support\Facades\DB;

trait SyncsTranslations
{
    protected function syncTranslations($record, array $data, string $relation, array $fields): void
    {
        foreach (['ar', 'en'] as $locale) {
            $values = [];
            foreach ($fields as $field) {
                $values[$field] = $data[$field.'_'.$locale] ?? null;
            }

            if (! array_filter($values)) {
                continue;
            }

            $values['locale'] = $locale;
            DB::table($record->{$relation}()->getRelated()->getTable())->updateOrInsert(
                [substr($record->{$relation}()->getForeignKeyName(), 0, -3).'_id' => $record->id, 'locale' => $locale],
                $values + ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
