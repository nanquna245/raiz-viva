<?php

namespace App\Filament\Resources\AboutPages\Pages;

use App\Filament\Resources\AboutPages\AboutPageResource;
use App\Models\AboutPage;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;

class EditAboutPage extends EditRecord
{
    protected static string $resource = AboutPageResource::class;

    protected static ?string $title = 'Página "Sobre nós"';

    /** Há só uma página: abre sempre o mesmo registo. */
    public function mount(int|string|null $record = null): void
    {
        parent::mount(AboutPage::current()->getKey());
    }

    public function getBreadcrumbs(): array
    {
        return [];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view')
                ->label('Ver no site')
                ->icon('heroicon-o-eye')
                ->color('gray')
                ->url(fn () => route('about', ['locale' => 'pt']))
                ->openUrlInNewTab(),
        ];
    }

    /** Depois de guardar, fica na mesma página. */
    protected function getRedirectUrl(): ?string
    {
        return null;
    }
}