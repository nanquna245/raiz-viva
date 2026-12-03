<?php

namespace App\Models\Concerns;

/**
 * Campos traduzíveis guardados em JSON: {"pt": "...", "fr": "...", "en": "..."}.
 * O modelo declara: protected array $translatable = ['title', ...];
 */
trait HasTranslations
{
    public function translate(string $attribute, ?string $locale = null): ?string
    {
        $values = $this->getAttribute($attribute);

        if (! is_array($values)) {
            return $values;
        }

        $locale ??= app()->getLocale();
        $fallback = 'pt';

        return filled($values[$locale] ?? null)
            ? $values[$locale]
            : ($values[$fallback] ?? collect($values)->first(fn ($v) => filled($v)));
    }

    public function initializeHasTranslations(): void
    {
        foreach ($this->translatable ?? [] as $attribute) {
            $this->mergeCasts([$attribute => 'array']);
        }
    }
}
