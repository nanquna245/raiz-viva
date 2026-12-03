<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Página "Sobre nós" editável no painel (um único registo).
 * content = ['pt' => [...], 'fr' => [...], 'en' => [...]]
 */
class AboutPage extends Model
{
    protected $fillable = ['content', 'image'];

    protected function casts(): array
    {
        return ['content' => 'array'];
    }

    public static function current(): self
    {
        return static::query()->first() ?? static::create(['content' => []]);
    }

    /** Texto na língua atual → português → ficheiro de línguas. */
    public function text(string $key): mixed
    {
        foreach ([app()->getLocale(), 'pt'] as $locale) {
            $value = data_get($this->content, "{$locale}.{$key}");
            if (filled($value)) {
                return $value;
            }
        }

        return __("site.about.{$key}");
    }

    /** Texto com parágrafos separados por uma linha em branco. */
    public function paragraphs(string $key): array
    {
        $value = $this->text($key);

        if (is_array($value)) {
            return $value;
        }

        return array_values(array_filter(array_map('trim', preg_split('/\R\s*\R/', (string) $value))));
    }

    /** Lista (valores, história, equipa…) na língua atual → português. */
    public function list(string $key): array
    {
        foreach ([app()->getLocale(), 'pt'] as $locale) {
            $items = data_get($this->content, "{$locale}.{$key}");
            if (is_array($items) && count($items)) {
                return array_values($items);
            }
        }

        return [];
    }

    public function imageUrl(): string
    {
        return $this->image
            ? Storage::disk('public')->url($this->image)
            : asset('img/alfabetizacao.svg');
    }
}