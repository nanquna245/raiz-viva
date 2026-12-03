<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Area;
use App\Models\Post;
use App\Models\Project;
use App\Models\Region;
use Illuminate\Database\Seeder;

/**
 * Arruma os dados de demonstração antes da publicação.
 * Pode ser corrido várias vezes sem duplicar nada:
 * php artisan db:seed --class=DemoContentFixSeeder
 */
class DemoContentFixSeeder extends Seeder
{
    public function run(): void
    {
        $this->projects();
        $this->news();
        $this->albums();
    }

    private function area(string $slug): ?int
    {
        return Area::where('slug', $slug)->value('id');
    }

    private function regions(array $slugs): array
    {
        return Region::whereIn('slug', $slugs)->pluck('id')->all();
    }

    private function projects(): void
    {
        $fictitious = [
            'pt' => '<p><em>Projeto fictício, criado para demonstração.</em></p>',
            'fr' => '<p><em>Projet fictif, créé à des fins de démonstration.</em></p>',
            'en' => '<p><em>Fictitious project, created for demonstration purposes.</em></p>',
        ];

        $projects = [
            [
                'slug' => 'escolas-comunitarias-de-bafata',
                'area' => 'educacao',
                'regions' => ['bafata', 'gabu'],
                'status' => 'ongoing',
                'start_date' => '2025-03-01',
                'end_date' => '2026-12-31',
                'is_featured' => true,
                // título e textos: mantém os que já existem
            ],
            [
                'slug' => 'agua-limpa-para-cacheu',
                'area' => 'agua-saneamento',
                'regions' => ['cacheu', 'oio'],
                'status' => 'planned',
                'start_date' => '2027-02-01',
                'end_date' => '2028-06-30',
                'is_featured' => true,
                'title' => ['pt' => 'Água Limpa para Cacheu', 'fr' => 'De l\'eau potable pour Cacheu', 'en' => 'Clean Water for Cacheu'],
                'summary' => [
                    'pt' => 'Construção de pontos de água e sensibilização para a higiene em comunidades rurais.',
                    'fr' => 'Construction de points d\'eau et sensibilisation à l\'hygiène dans les communautés rurales.',
                    'en' => 'Building water points and promoting hygiene awareness in rural communities.',
                ],
                'body' => [
                    'pt' => '<p>Este projeto prevê a construção e a manutenção de pontos de água potável, em parceria com comités locais de gestão da água.</p><p>Ao mesmo tempo, faz sessões de sensibilização sobre higiene e saneamento nas escolas e nos centros comunitários.</p>',
                    'fr' => '<p>Ce projet prévoit la construction et l\'entretien de points d\'eau potable, en partenariat avec des comités locaux de gestion de l\'eau.</p><p>En parallèle, il organise des séances de sensibilisation à l\'hygiène et à l\'assainissement dans les écoles et les centres communautaires.</p>',
                    'en' => '<p>This project plans to build and maintain safe drinking-water points, in partnership with local water management committees.</p><p>Alongside this, it runs hygiene and sanitation awareness sessions in schools and community centres.</p>',
                ],
            ],
            [
                'slug' => 'saude-perto-de-casa',
                'area' => 'saude',
                'regions' => ['cacheu'],
                'status' => 'ongoing',
                'start_date' => '2025-01-15',
                'end_date' => '2027-06-30',
                'is_featured' => true,
                'title' => ['pt' => 'Saúde perto de casa', 'fr' => 'La santé près de chez soi', 'en' => 'Health close to home'],
                'summary' => [
                    'pt' => 'Uma equipa móvel leva consultas e sessões de prevenção às aldeias mais isoladas.',
                    'fr' => 'Une équipe mobile apporte des consultations et des séances de prévention dans les villages les plus isolés.',
                    'en' => 'A mobile team brings check-ups and prevention sessions to the most isolated villages.',
                ],
                'body' => [
                    'pt' => '<p>Uma equipa de saúde móvel visita regularmente aldeias afastadas dos centros de saúde, com consultas de rotina e acompanhamento de grávidas e crianças pequenas.</p><p>Em cada visita, a equipa organiza também sessões de prevenção com as famílias e os agentes de saúde comunitários.</p>',
                    'fr' => '<p>Une équipe de santé mobile visite régulièrement les villages éloignés des centres de santé, avec des consultations de routine et le suivi des femmes enceintes et des jeunes enfants.</p><p>À chaque visite, l\'équipe organise aussi des séances de prévention avec les familles et les agents de santé communautaires.</p>',
                    'en' => '<p>A mobile health team regularly visits villages far from health centres, providing routine check-ups and follow-up for pregnant women and young children.</p><p>At each visit, the team also runs prevention sessions with families and community health workers.</p>',
                ],
            ],
            [
                'slug' => 'hortas-de-mulheres-de-bolama',
                'area' => 'agricultura',
                'regions' => ['bolama'],
                'status' => 'completed',
                'start_date' => '2023-04-01',
                'end_date' => '2024-10-31',
                'is_featured' => false,
                'title' => ['pt' => 'Hortas de Mulheres de Bolama', 'fr' => 'Jardins des femmes de Bolama', 'en' => 'Bolama Women\'s Gardens'],
                'summary' => [
                    'pt' => 'Apoio a grupos de mulheres na produção hortícola, com formação, sementes e acesso ao mercado.',
                    'fr' => 'Soutien aux groupements de femmes pour la production maraîchère : formation, semences et accès au marché.',
                    'en' => 'Supporting women\'s groups in vegetable farming with training, seeds and market access.',
                ],
                'body' => [
                    'pt' => '<p>O projeto apoiou grupos de mulheres agricultoras com formação em técnicas de horticultura, sementes, ferramentas e sistemas simples de rega.</p><p>Também ajudou os grupos a organizar a venda dos seus produtos nos mercados locais.</p>',
                    'fr' => '<p>Le projet a soutenu des groupements de femmes agricultrices avec une formation aux techniques maraîchères, des semences, des outils et des systèmes d\'irrigation simples.</p><p>Il a aussi aidé les groupements à organiser la vente de leurs produits sur les marchés locaux.</p>',
                    'en' => '<p>The project supported women farmers\' groups with training in vegetable-growing techniques, seeds, tools and simple irrigation systems.</p><p>It also helped the groups organise the sale of their produce at local markets.</p>',
                ],
            ],
            [
                'slug' => 'ler-e-contar',
                'area' => 'educacao',
                'regions' => ['bolama'],
                'status' => 'completed',
                'start_date' => '2022-09-01',
                'end_date' => '2024-06-30',
                'is_featured' => false,
                'title' => ['pt' => 'Ler e contar', 'fr' => 'Lire et compter', 'en' => 'Reading and counting'],
                'summary' => [
                    'pt' => 'Aulas de alfabetização para adultos, ao fim da tarde, na própria comunidade.',
                    'fr' => 'Des cours d\'alphabétisation pour adultes, en fin d\'après-midi, au sein même de la communauté.',
                    'en' => 'Evening literacy classes for adults, held in the community itself.',
                ],
                'body' => [
                    'pt' => '<p>O projeto organizou aulas de leitura, escrita e cálculo para adultos, ao fim da tarde, para que pudessem participar depois do trabalho.</p><p>As aulas foram dadas por monitores da própria comunidade, com materiais adaptados à vida diária.</p>',
                    'fr' => '<p>Le projet a organisé des cours de lecture, d\'écriture et de calcul pour adultes, en fin d\'après-midi, afin qu\'ils puissent y participer après le travail.</p><p>Les cours ont été donnés par des animateurs de la communauté, avec des supports adaptés à la vie quotidienne.</p>',
                    'en' => '<p>The project organised reading, writing and arithmetic classes for adults in the late afternoon, so they could attend after work.</p><p>Classes were led by facilitators from the community, using materials adapted to daily life.</p>',
                ],
            ],
        ];

        foreach ($projects as $data) {
            $project = Project::firstOrNew(['slug' => $data['slug']]);

            foreach (['title', 'summary', 'body'] as $field) {
                if (isset($data[$field])) {
                    $text = $data[$field];
                    if ($field === 'body') {
                        $text = array_map(fn ($html, $l) => $html . $fictitious[$l], $text, array_keys($text));
                        $text = array_combine(['pt', 'fr', 'en'], $text);
                    }
                    $project->{$field} = $text;
                }
            }

            $project->area_id = $this->area($data['area']);
            $project->status = $data['status'];
            $project->start_date = $data['start_date'];
            $project->end_date = $data['end_date'];
            $project->is_featured = $data['is_featured'];
            $project->is_published = true;
            $project->beneficiaries = '[0 000]'; // marcador: nunca números inventados
            $project->save();

            $project->regions()->sync($this->regions($data['regions']));

            $this->command?->info("Projeto: {$data['slug']}");
        }
    }

    private function news(): void
    {
        $post = Post::all()->first(fn (Post $p) => str_starts_with(trim($p->title['pt'] ?? ''), 'Início das aulas'));

        if (! $post) {
            return;
        }

        $post->area_id = $this->area('educacao');
        $post->title = [
            'pt' => 'Início das aulas nas Escolas Comunitárias',
            'fr' => 'Rentrée dans les écoles communautaires',
            'en' => 'Classes begin in the community schools',
        ];
        $post->excerpt = [
            'pt' => 'As aulas recomeçaram nas escolas comunitárias apoiadas pelo projeto, com professores formados e novo material escolar.',
            'fr' => 'Les cours ont repris dans les écoles communautaires soutenues par le projet, avec des enseignants formés et du nouveau matériel scolaire.',
            'en' => 'Classes have resumed in the community schools supported by the project, with trained teachers and new school supplies.',
        ];
        $post->body = [
            'pt' => '<p>O novo ano letivo começou nas escolas comunitárias apoiadas pela Raiz Viva. Os professores participaram numa formação antes do início das aulas e as escolas receberam kits de material escolar.</p><p>As associações de pais ajudaram a preparar as salas e a organizar o regresso dos alunos.</p><p><em>Notícia fictícia, criada para demonstração.</em></p>',
            'fr' => '<p>La nouvelle année scolaire a commencé dans les écoles communautaires soutenues par Raiz Viva. Les enseignants ont suivi une formation avant la rentrée et les écoles ont reçu des kits de fournitures scolaires.</p><p>Les associations de parents ont aidé à préparer les salles et à organiser le retour des élèves.</p><p><em>Actualité fictive, créée à des fins de démonstration.</em></p>',
            'en' => '<p>The new school year has started in the community schools supported by Raiz Viva. Teachers took part in training before classes began and the schools received kits of school supplies.</p><p>Parent associations helped prepare the classrooms and organise the pupils\' return.</p><p><em>Fictitious news item, created for demonstration purposes.</em></p>',
        ];
        $post->save();

        $this->command?->info('Notícia corrigida: Início das aulas');
    }

    private function albums(): void
    {
        foreach (Album::all() as $album) {
            $titlePt = trim($album->title['pt'] ?? '');
            $descPt = trim($album->description['pt'] ?? '');

            // Álbum de teste cujo título é texto de instruções
            if ($titlePt === 'e a área Agricultura.') {
                $album->delete();
                $this->command?->info('Álbum de teste apagado: "e a área Agricultura."');
                continue;
            }

            // Álbum da plantação com descrição de teste
            if ($descPt === 'e a área Agricultura.' || str_starts_with($titlePt, 'Dia da plantação')) {
                $album->description = [
                    'pt' => 'Plantação de árvores, rega, viveiro comunitário e mangal. Ilustrações fictícias de demonstração.',
                    'fr' => 'Plantation d\'arbres, arrosage, pépinière communautaire et mangrove. Illustrations fictives de démonstration.',
                    'en' => 'Tree planting, watering, a community nursery and mangroves. Fictitious demo illustrations.',
                ];
                $album->save();
                $this->command?->info('Álbum corrigido: ' . $titlePt);
            }
        }
    }
}
