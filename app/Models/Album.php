<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Album extends Model
{
    use HasTranslations;

    protected $fillable = [
        'slug', 'title', 'description', 'area_id',
        'event_date', 'images', 'is_published',
    ];

    protected array $translatable = ['title', 'description'];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'images' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    /** URL da primeira imagem (capa do álbum). */
    public function coverUrl(): ?string
    {
        $first = $this->images[0] ?? null;

        return $first ? Storage::disk('public')->url($first) : null;
    }

    /** URLs de todas as imagens, pela ordem definida no painel. */
    public function imageUrls(): array
    {
        return collect($this->images ?? [])
            ->map(fn (string $path) => Storage::disk('public')->url($path))
            ->all();
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }
        /** Capa do álbum, ou a ilustração da área se ainda não tiver imagens. */
    public function coverOrFallback(): string
    {
        return $this->coverUrl()
            ?? $this->area?->illustration()
            ?? asset('img/alfabetizacao.svg');
    }

    public function imageCount(): int
    {
        return count($this->images ?? []);
    }
}