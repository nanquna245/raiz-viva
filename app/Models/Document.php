<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Document extends Model
{
    use HasTranslations;

    protected $fillable = [
        'title', 'description', 'document_category_id',
        'year', 'file', 'file_name', 'is_published',
    ];

    protected array $translatable = ['title', 'description'];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(DocumentCategory::class, 'document_category_id');
    }

    public function fileUrl(): ?string
    {
        return $this->file ? Storage::disk('public')->url($this->file) : null;
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }
        /** Ex.: "PDF · 1,2 MB" */
    public function sizeLabel(): string
    {
        $bytes = $this->file && Storage::disk('public')->exists($this->file)
            ? Storage::disk('public')->size($this->file)
            : 0;

        if ($bytes >= 1048576) {
            return 'PDF · ' . number_format($bytes / 1048576, 1, ',', ' ') . ' MB';
        }

        return 'PDF · ' . max(1, (int) round($bytes / 1024)) . ' KB';
    }
}