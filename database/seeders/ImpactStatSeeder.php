<?php

namespace Database\Seeders;

use App\Models\ImpactStat;
use Illuminate\Database\Seeder;

class ImpactStatSeeder extends Seeder
{
    public function run(): void
    {
        $stats = [
            ['key' => 'people', 'value' => '[0 000]',
             'label' => ['pt' => 'pessoas apoiadas', 'fr' => 'personnes soutenues', 'en' => 'people supported']],
            ['key' => 'projects', 'value' => '[00]',
             'label' => ['pt' => 'projetos ativos', 'fr' => 'projets actifs', 'en' => 'active projects']],
            ['key' => 'regions', 'value' => '[0]',
             'label' => ['pt' => 'regiões de intervenção', 'fr' => 'régions d\'intervention', 'en' => 'regions of intervention']],
            ['key' => 'partners', 'value' => '[00]',
             'label' => ['pt' => 'parceiros', 'fr' => 'partenaires', 'en' => 'partners']],
        ];

        foreach ($stats as $i => $stat) {
            // firstOrCreate: não apaga valores que já tenham sido preenchidos no painel
            ImpactStat::firstOrCreate(['key' => $stat['key']], $stat + ['sort' => $i + 1]);
        }
    }
}