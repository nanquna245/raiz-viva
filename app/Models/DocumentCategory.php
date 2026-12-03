<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocumentCategory extends Model
{
    use HasTranslations;

    protected $fillable = ['slug', 'name', 'sort'];

    protected array $translatable = ['name'];

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }
}