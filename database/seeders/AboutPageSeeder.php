<?php

namespace Database\Seeders;

use App\Models\AboutPage;
use Illuminate\Database\Seeder;

/**
 * Copia os textos de lang/{pt,fr,en}/site.php para a página editável.
 * Não apaga o que já tiver sido editado no painel.
 */
class AboutPageSeeder extends Seeder
{
    public function run(): void
    {
        $page = AboutPage::current();

        if (filled($page->content)) {
            $this->command?->info('A página "Sobre nós" já tem conteúdo — nada foi alterado.');
            return;
        }

        $content = [];

        foreach (['pt', 'fr', 'en'] as $locale) {
            $a = trans('site.about', [], $locale);

            $content[$locale] = [
                'lead' => $a['lead'],
                'who_title' => $a['who_title'],
                'who_text' => implode("\n\n", $a['who_text']),
                'mission_text' => $a['mission_text'],
                'vision_text' => $a['vision_text'],
                'values_title' => $a['values_title'],
                'values' => $a['values'],
                'history_title' => $a['history_title'],
                'history' => $a['history'],
                'where_title' => $a['where_title'],
                'team_title' => $a['team_title'],
                'team' => array_map(fn ($role) => ['name' => $a['name_placeholder'], 'role' => $role], $a['team']),
                'governance' => $a['governance'],
            ];
        }

        $page->update(['content' => $content]);
        $this->command?->info('Textos da página "Sobre nós" copiados para o painel.');
    }
}