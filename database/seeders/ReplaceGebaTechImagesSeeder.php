<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Area;
use Illuminate\Database\Seeder;

/**
 * Substitui as imagens publicitárias da GebaTech (carregadas por engano num álbum de teste)
 * por ilustrações fictícias de plantação. Correr uma vez:
 * php artisan db:seed --class=ReplaceGebaTechImagesSeeder
 */
class ReplaceGebaTechImagesSeeder extends Seeder
{
    private const GEBATECH_FILES = [
        'AxzFZuW7KlNYQUUKaD7tzPZOvtMwzyl8LH64yMuk.png',
        'XoYnof7gzgqykN1FqxjXtgDQndD9vzUJ5bvURnq7.png',
        'lHlPfojsBONLO5owDnL8tDpNvvOeArfkKDrcpruH.png',
        's4aHpUm0QFQCJURXiA40KgRrl0hqWfBksngBM4Jr.png',
    ];

    private const NEW_IMAGES = [
        'gallery-demo/plantacao-arvores.svg',
        'gallery-demo/plantacao-rega.svg',
        'gallery-demo/plantacao-viveiro.svg',
        'gallery-demo/plantacao-mangal.svg',
    ];

    public function run(): void
    {
        $agricultura = Area::where('slug', 'agricultura')->value('id');

        foreach (Album::all() as $album) {
            $usesGebaTech = collect($album->images ?? [])
                ->contains(fn (string $path) => in_array(basename($path), self::GEBATECH_FILES, true));

            if (! $usesGebaTech) {
                continue;
            }

            $title = $album->title ?? [];
            $description = $album->description ?? [];

            $album->images = self::NEW_IMAGES;
            $album->area_id ??= $agricultura;
            $album->title = array_filter($title) + [
                'fr' => 'Journée de plantation à Bolama',
                'en' => 'Tree-planting day in Bolama',
            ];
            $album->description = array_filter($description) ? $description : [
                'pt' => 'Plantação de árvores, rega, viveiro comunitário e mangal. Ilustrações fictícias de demonstração.',
                'fr' => 'Plantation d\'arbres, arrosage, pépinière communautaire et mangrove. Illustrations fictives de démonstration.',
                'en' => 'Tree planting, watering, a community nursery and mangroves. Fictitious demo illustrations.',
            ];
            $album->save();

            $this->command?->info('Álbum atualizado: ' . ($title['pt'] ?? $album->slug));
        }
    }
}
