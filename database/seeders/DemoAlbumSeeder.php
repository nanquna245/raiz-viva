<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Area;
use Illuminate\Database\Seeder;

/**
 * Álbuns fictícios de demonstração (ilustrações em storage/app/public/gallery-demo).
 * Correr: php artisan db:seed --class=DemoAlbumSeeder
 */
class DemoAlbumSeeder extends Seeder
{
    public function run(): void
    {
        $areaId = fn (string $slug) => Area::where('slug', $slug)->value('id');

        $albums = [
            [
                'slug' => 'escolas-comunitarias-em-imagens',
                'area_id' => $areaId('educacao'),
                'event_date' => now()->subDays(20)->toDateString(),
                'images' => [
                    'gallery-demo/hero-escola.svg',
                    'gallery-demo/sala-aula.svg',
                    'gallery-demo/alfabetizacao.svg',
                ],
                'title' => [
                    'pt' => 'Escolas comunitárias em imagens',
                    'fr' => 'Les écoles communautaires en images',
                    'en' => 'Community schools in pictures',
                ],
                'description' => [
                    'pt' => 'Salas de aula, alfabetização de adultos e o dia a dia nas escolas apoiadas. Ilustrações fictícias de demonstração.',
                    'fr' => 'Salles de classe, alphabétisation des adultes et vie quotidienne dans les écoles soutenues. Illustrations fictives de démonstration.',
                    'en' => 'Classrooms, adult literacy and daily life in the schools we support. Fictitious demo illustrations.',
                ],
            ],
            [
                'slug' => 'saude-e-agua-nas-comunidades',
                'area_id' => $areaId('saude'),
                'event_date' => now()->subDays(8)->toDateString(),
                'images' => [
                    'gallery-demo/saude.svg',
                    'gallery-demo/maes.svg',
                    'gallery-demo/poco.svg',
                    'gallery-demo/horta.svg',
                ],
                'title' => [
                    'pt' => 'Saúde, água e hortas nas comunidades',
                    'fr' => 'Santé, eau et jardins dans les communautés',
                    'en' => 'Health, water and gardens in the communities',
                ],
                'description' => [
                    'pt' => 'Consultas móveis, saúde materna, pontos de água e hortas comunitárias. Ilustrações fictícias de demonstração.',
                    'fr' => 'Consultations mobiles, santé maternelle, points d\'eau et jardins communautaires. Illustrations fictives de démonstration.',
                    'en' => 'Mobile clinics, maternal health, water points and community gardens. Fictitious demo illustrations.',
                ],
            ],
        ];

        foreach ($albums as $album) {
            Album::updateOrCreate(['slug' => $album['slug']], $album + ['is_published' => true]);
        }
    }
}
