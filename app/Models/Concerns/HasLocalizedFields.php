<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Collection;

/**
 * Resolves translated fields with an honest fallback chain:
 * requested locale -> configured default locale -> any available translation.
 */
trait HasLocalizedFields
{
    public function localized(string $field, ?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();
        $fallback = config('madar.default_locale', 'ar');

        /** @var Collection $translations */
        $translations = $this->relationLoaded('translations')
            ? $this->getRelation('translations')
            : $this->translations()->whereIn('locale', array_unique([$locale, $fallback]))->get();

        $translation = $translations->firstWhere('locale', $locale)
            ?? $translations->firstWhere('locale', $fallback)
            ?? $translations->first();

        return $translation?->{$field};
    }

    public function activeTranslation(): ?object
    {
        $locale = app()->getLocale();
        $fallback = config('madar.default_locale', 'ar');

        $translations = $this->relationLoaded('translations')
            ? $this->getRelation('translations')
            : $this->translations()->whereIn('locale', array_unique([$locale, $fallback]))->get();

        return $translations->firstWhere('locale', $locale)
            ?? $translations->firstWhere('locale', $fallback)
            ?? $translations->first();
    }

    public function getTitleAttribute($value): ?string
    {
        return $this->localized('title') ?: ($value === null ? null : (string) $value);
    }

    public function getNameAttribute($value): ?string
    {
        return $this->localized('name') ?: ($value === null ? null : (string) $value);
    }

    public function getSlugAttribute($value): ?string
    {
        return $this->localized('slug') ?: ($value === null ? null : (string) $value);
    }

    public function getSummaryAttribute($value): ?string
    {
        return $this->localized('summary') ?: ($value === null ? null : (string) $value);
    }

    public function getExcerptAttribute($value): ?string
    {
        return $this->localized('excerpt') ?: ($value === null ? null : (string) $value);
    }

    public function getBodyAttribute($value): ?string
    {
        return $this->localized('body') ?: ($value === null ? null : (string) $value);
    }

    public function getDescriptionAttribute($value): ?string
    {
        return $this->localized('description') ?: ($value === null ? null : (string) $value);
    }

    public function getBestTimeAttribute($value): ?string
    {
        return $this->localized('best_time') ?: ($value === null ? null : (string) $value);
    }

    public function getQuestionAttribute($value): ?string
    {
        return $this->localized('question') ?: ($value === null ? null : (string) $value);
    }

    public function getAnswerAttribute($value): ?string
    {
        return $this->localized('answer') ?: ($value === null ? null : (string) $value);
    }

    public function getSeoTitleAttribute($value): ?string
    {
        return $this->localized('seo_title') ?: ($value === null ? null : (string) $value);
    }

    public function getSeoDescriptionAttribute($value): ?string
    {
        return $this->localized('seo_description') ?: ($value === null ? null : (string) $value);
    }
}
