<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Post;
use Illuminate\Database\Seeder;

/**
 * Notícias fictícias de demonstração (sem números inventados).
 * Correr: php artisan db:seed --class=DemoNewsSeeder
 */
class DemoNewsSeeder extends Seeder
{
    public function run(): void
    {
        $areaId = fn (string $slug) => Area::where('slug', $slug)->value('id');

        $posts = [
            [
                'slug' => 'campanha-de-saude-materna-em-cacheu',
                'area_id' => $areaId('saude'),
                'published_at' => now()->subDays(5)->setTime(10, 0),
                'title' => [
                    'pt' => 'Campanha de saúde materna chega às aldeias de Cacheu',
                    'fr' => 'La campagne de santé maternelle arrive dans les villages de Cacheu',
                    'en' => 'Maternal health campaign reaches villages in Cacheu',
                ],
                'excerpt' => [
                    'pt' => 'A equipa móvel de saúde visitou várias aldeias para consultas pré-natais e sessões de sensibilização com as mães.',
                    'fr' => 'L\'équipe de santé mobile a visité plusieurs villages pour des consultations prénatales et des séances de sensibilisation avec les mères.',
                    'en' => 'The mobile health team visited several villages for antenatal check-ups and awareness sessions with mothers.',
                ],
                'body' => [
                    'pt' => '<p>Durante esta campanha, a equipa móvel de saúde realizou consultas pré-natais e acompanhou mães e recém-nascidos em aldeias de difícil acesso da região de Cacheu.</p><p>As sessões de sensibilização abordaram a alimentação durante a gravidez, a importância das consultas regulares e os sinais de alerta que exigem uma ida rápida ao centro de saúde.</p><p>A campanha foi organizada em conjunto com as parteiras tradicionais e os líderes comunitários de cada aldeia.</p><p><em>Notícia fictícia, criada para demonstração.</em></p>',
                    'fr' => '<p>Pendant cette campagne, l\'équipe de santé mobile a réalisé des consultations prénatales et suivi des mères et des nouveau-nés dans des villages difficiles d\'accès de la région de Cacheu.</p><p>Les séances de sensibilisation ont porté sur l\'alimentation pendant la grossesse, l\'importance des consultations régulières et les signes d\'alerte qui exigent de se rendre rapidement au centre de santé.</p><p>La campagne a été organisée avec les accoucheuses traditionnelles et les responsables communautaires de chaque village.</p><p><em>Actualité fictive, créée à des fins de démonstration.</em></p>',
                    'en' => '<p>During this campaign, the mobile health team carried out antenatal check-ups and followed up with mothers and newborns in hard-to-reach villages in the Cacheu region.</p><p>Awareness sessions covered nutrition during pregnancy, the importance of regular check-ups and the warning signs that require a quick visit to the health centre.</p><p>The campaign was organised together with traditional birth attendants and community leaders in each village.</p><p><em>Fictitious news item, created for demonstration purposes.</em></p>',
                ],
            ],
            [
                'slug' => 'comites-de-agua-formados-em-oio',
                'area_id' => $areaId('agua-saneamento'),
                'published_at' => now()->subDays(12)->setTime(9, 30),
                'title' => [
                    'pt' => 'Comités de água recebem formação em manutenção de poços',
                    'fr' => 'Les comités de l\'eau formés à l\'entretien des puits',
                    'en' => 'Water committees trained in well maintenance',
                ],
                'excerpt' => [
                    'pt' => 'Membros dos comités locais de Oio aprenderam a cuidar dos pontos de água e a organizar a sua gestão.',
                    'fr' => 'Des membres des comités locaux d\'Oio ont appris à entretenir les points d\'eau et à en organiser la gestion.',
                    'en' => 'Members of local committees in Oio learned how to look after water points and organise their management.',
                ],
                'body' => [
                    'pt' => '<p>Os comités de gestão da água de várias comunidades da região de Oio participaram numa formação prática sobre a manutenção de poços e bombas manuais.</p><p>Os participantes aprenderam a identificar avarias simples, a manter a zona à volta do poço limpa e a organizar uma pequena contribuição comunitária para reparações.</p><p>O objetivo é que cada comunidade consiga manter o seu ponto de água a funcionar durante muitos anos, de forma autónoma.</p><p><em>Notícia fictícia, criada para demonstração.</em></p>',
                    'fr' => '<p>Les comités de gestion de l\'eau de plusieurs communautés de la région d\'Oio ont suivi une formation pratique sur l\'entretien des puits et des pompes manuelles.</p><p>Les participants ont appris à repérer les pannes simples, à garder propre la zone autour du puits et à organiser une petite contribution communautaire pour les réparations.</p><p>L\'objectif est que chaque communauté puisse faire fonctionner son point d\'eau pendant de nombreuses années, de façon autonome.</p><p><em>Actualité fictive, créée à des fins de démonstration.</em></p>',
                    'en' => '<p>Water management committees from several communities in the Oio region took part in hands-on training on maintaining wells and hand pumps.</p><p>Participants learned how to spot simple faults, keep the area around the well clean and organise a small community contribution for repairs.</p><p>The aim is for each community to keep its water point working for many years, on its own.</p><p><em>Fictitious news item, created for demonstration purposes.</em></p>',
                ],
            ],
        ];

        foreach ($posts as $post) {
            Post::updateOrCreate(['slug' => $post['slug']], $post + ['is_published' => true]);
        }
    }
}
