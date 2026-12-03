<?php

namespace Database\Seeders;

use App\Models\Document;
use App\Models\DocumentCategory;
use Illuminate\Database\Seeder;

/**
 * Documentos PDF de demonstração (storage/app/public/documents-demo).
 * Correr: php artisan db:seed --class=DemoDocumentSeeder
 */
class DemoDocumentSeeder extends Seeder
{
    public function run(): void
    {
        $cat = fn (string $slug) => DocumentCategory::where('slug', $slug)->value('id');

        $documents = [
            [
                'file' => 'documents-demo/relatorio-anual-2025-exemplo.pdf',
                'document_category_id' => $cat('relatorios-anuais'),
                'year' => 2025,
                'title' => ['pt' => 'Relatório anual 2025 (exemplo)', 'fr' => 'Rapport annuel 2025 (exemple)', 'en' => 'Annual report 2025 (sample)'],
                'description' => ['pt' => 'Atividades do ano por área de intervenção.', 'fr' => 'Activités de l\'année par domaine d\'intervention.', 'en' => 'The year\'s activities by area of work.'],
            ],
            [
                'file' => 'documents-demo/relatorio-financeiro-2025-exemplo.pdf',
                'document_category_id' => $cat('relatorios-financeiros'),
                'year' => 2025,
                'title' => ['pt' => 'Relatório financeiro e contas 2025 (exemplo)', 'fr' => 'Rapport financier et comptes 2025 (exemple)', 'en' => 'Financial report and accounts 2025 (sample)'],
                'description' => ['pt' => 'Origem e aplicação dos fundos, com valores em marcadores.', 'fr' => 'Origine et utilisation des fonds, avec des valeurs fictives.', 'en' => 'Sources and use of funds, with placeholder values.'],
            ],
            [
                'file' => 'documents-demo/estatutos-da-associacao-exemplo.pdf',
                'document_category_id' => $cat('estatutos-governacao'),
                'year' => null,
                'title' => ['pt' => 'Estatutos da associação (exemplo)', 'fr' => 'Statuts de l\'association (exemple)', 'en' => 'Statutes of the association (sample)'],
                'description' => ['pt' => 'Denominação, fins e órgãos sociais.', 'fr' => 'Dénomination, objet et organes.', 'en' => 'Name, purpose and governing bodies.'],
            ],
            [
                'file' => 'documents-demo/avaliacao-escolas-comunitarias-exemplo.pdf',
                'document_category_id' => $cat('estudos-avaliacoes'),
                'year' => 2025,
                'title' => ['pt' => 'Avaliação do projeto Escolas Comunitárias (exemplo)', 'fr' => 'Évaluation du projet Écoles communautaires (exemple)', 'en' => 'Community Schools project evaluation (sample)'],
                'description' => ['pt' => 'Objetivos, metodologia e recomendações.', 'fr' => 'Objectifs, méthodologie et recommandations.', 'en' => 'Objectives, methodology and recommendations.'],
            ],
            [
                'file' => 'documents-demo/relatorio-anual-2024-exemplo.pdf',
                'document_category_id' => $cat('relatorios-anuais'),
                'year' => 2024,
                'title' => ['pt' => 'Relatório anual 2024 (exemplo)', 'fr' => 'Rapport annuel 2024 (exemple)', 'en' => 'Annual report 2024 (sample)'],
                'description' => ['pt' => 'Principais atividades e perspetivas.', 'fr' => 'Principales activités et perspectives.', 'en' => 'Main activities and outlook.'],
            ],
        ];

        foreach ($documents as $document) {
            Document::updateOrCreate(
                ['file' => $document['file']],
                $document + ['file_name' => basename($document['file']), 'is_published' => true],
            );
        }
    }
}
