<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    use HasTranslations;

    protected $fillable = [
        'slug', 'title', 'excerpt', 'body', 'area_id',
        'image', 'published_at', 'is_published',
    ];

    protected array $translatable = ['title', 'excerpt', 'body'];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    /** Só notícias publicadas e com data já passada. */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }
    public function imageUrl(): string
    {
        return $this->image
            ? Storage::disk('public')->url($this->image)
            : ($this->area?->illustration() ?? asset('img/maes.svg'));
    }
}