<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Area extends Model
{
    use HasTranslations;

    protected $fillable = ['slug', 'name', 'description', 'icon', 'sort'];

    protected array $translatable = ['name', 'description'];

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    /** Ilustração fictícia usada quando um projeto/notícia não tem imagem. */
    public function illustration(): string
    {
        return asset('img/' . match ($this->slug) {
            'educacao' => 'sala-aula.svg',
            'saude' => 'saude.svg',
            'agricultura' => 'horta.svg',
            'agua-saneamento' => 'poco.svg',
            default => 'alfabetizacao.svg',
        });
    }

    /** Traço SVG do ícone da área (do design aprovado). */
    public function iconPath(): string
    {
        return match ($this->slug) {
            'educacao' => 'M22 10 12 5 2 10l10 5 10-5zM6 12v5c3 2 9 2 12 0v-5',
            'saude' => 'M20.8 6.6a5 5 0 0 0-8.8-2.4 5 5 0 0 0-8.8 2.4C2.6 12 12 19 12 19s9.4-7 8.8-12.4zM12 8v6M9 11h6',
            'agricultura' => 'M12 21V11M12 13c-4 0-7-3-7-7 4 0 7 3 7 7zM12 11c3.5 0 6-2.5 6-6-3.5 0-6 2.5-6 6z',
            'agua-saneamento' => 'M12 3s6 7 6 11a6 6 0 0 1-12 0c0-4 6-11 6-11z',
            default => 'M12 3v18M3 12h18',
        };
    }

    /** Classe CSS da etiqueta colorida da área. */
    public function chipClass(): string
    {
        return 'chip-area-' . $this->slug;
    }
}