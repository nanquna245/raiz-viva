<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Region;
use Illuminate\Database\Seeder;

class AreaRegionSeeder extends Seeder
{
    public function run(): void
    {
        $areas = [
            [
                'slug' => 'educacao',
                'icon' => 'heroicon-o-academic-cap',
                'name' => ['pt' => 'Educação', 'fr' => 'Éducation', 'en' => 'Education'],
                'description' => [
                    'pt' => 'Escolas comunitárias, material escolar e apoio para que as raparigas continuem a estudar.',
                    'fr' => 'Écoles communautaires, fournitures scolaires et soutien pour que les filles poursuivent leurs études.',
                    'en' => 'Community schools, school supplies and support so that girls stay in school.',
                ],
            ],
            [
                'slug' => 'saude',
                'icon' => 'heroicon-o-heart',
                'name' => ['pt' => 'Saúde', 'fr' => 'Santé', 'en' => 'Health'],
                'description' => [
                    'pt' => 'Consultas móveis, saúde materna e campanhas de prevenção nas aldeias.',
                    'fr' => 'Consultations mobiles, santé maternelle et campagnes de prévention dans les villages.',
                    'en' => 'Mobile clinics, maternal health and prevention campaigns in the villages.',
                ],
            ],
            [
                'slug' => 'agricultura',
                'icon' => 'heroicon-o-sun',
                'name' => ['pt' => 'Agricultura', 'fr' => 'Agriculture', 'en' => 'Agriculture'],
                'description' => [
                    'pt' => 'Formação em técnicas sustentáveis, sementes e apoio à venda das colheitas.',
                    'fr' => 'Formation aux techniques durables, semences et appui à la vente des récoltes.',
                    'en' => 'Training in sustainable techniques, seeds and support for selling harvests.',
                ],
            ],
            [
                'slug' => 'agua-saneamento',
                'icon' => 'heroicon-o-beaker',
                'name' => ['pt' => 'Água e saneamento', 'fr' => 'Eau et assainissement', 'en' => 'Water and sanitation'],
                'description' => [
                    'pt' => 'Poços, pontos de água potável e boas práticas de higiene.',
                    'fr' => 'Puits, points d\'eau potable et bonnes pratiques d\'hygiène.',
                    'en' => 'Wells, safe drinking-water points and good hygiene practices.',
                ],
            ],
        ];

        foreach ($areas as $i => $area) {
            Area::updateOrCreate(['slug' => $area['slug']], $area + ['sort' => $i + 1]);
        }

        foreach (['Bafatá', 'Cacheu', 'Oio', 'Gabú', 'Bolama'] as $i => $name) {
            Region::updateOrCreate(
                ['slug' => str($name)->slug()->toString()],
                ['name' => $name, 'sort' => $i + 1],
            );
        }
    }
}