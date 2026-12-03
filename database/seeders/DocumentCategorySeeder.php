<?php

namespace Database\Seeders;

use App\Models\DocumentCategory;
use Illuminate\Database\Seeder;

class DocumentCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['slug' => 'relatorios-anuais',
             'name' => ['pt' => 'Relatórios anuais', 'fr' => 'Rapports annuels', 'en' => 'Annual reports']],
            ['slug' => 'relatorios-financeiros',
             'name' => ['pt' => 'Relatórios financeiros', 'fr' => 'Rapports financiers', 'en' => 'Financial reports']],
            ['slug' => 'estatutos-governacao',
             'name' => ['pt' => 'Estatutos e governação', 'fr' => 'Statuts et gouvernance', 'en' => 'Statutes and governance']],
            ['slug' => 'estudos-avaliacoes',
             'name' => ['pt' => 'Estudos e avaliações', 'fr' => 'Études et évaluations', 'en' => 'Studies and evaluations']],
        ];

        foreach ($categories as $i => $category) {
            DocumentCategory::updateOrCreate(['slug' => $category['slug']], $category + ['sort' => $i + 1]);
        }
    }
}