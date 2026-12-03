<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends Model
{
    use HasTranslations;

    public const STATUSES = ['planned', 'ongoing', 'completed'];

    protected $fillable = [
        'slug', 'title', 'summary', 'body', 'area_id', 'status',
        'start_date', 'end_date', 'image', 'beneficiaries',
        'is_featured', 'is_published',
    ];

    protected array $translatable = ['title', 'summary', 'body'];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function regions(): BelongsToMany
    {
        return $this->belongsToMany(Region::class);
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }
        public function imageUrl(): string
    {
        return $this->image
            ? Storage::disk('public')->url($this->image)
            : ($this->area?->illustration() ?? asset('img/alfabetizacao.svg'));
    }

    /** Ex.: "2025 – 2026" */
    public function period(): string
    {
        $start = $this->start_date?->year;
        $end = $this->end_date?->year;

        return match (true) {
            $start && $end && $start !== $end => "{$start} – {$end}",
            (bool) $start => (string) $start,
            (bool) $end => (string) $end,
            default => '—',
        };
    }
}
