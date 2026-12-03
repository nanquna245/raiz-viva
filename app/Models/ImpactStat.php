<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class ImpactStat extends Model
{
    use HasTranslations;

    protected $fillable = ['key', 'label', 'value', 'sort'];

    protected array $translatable = ['label'];
}