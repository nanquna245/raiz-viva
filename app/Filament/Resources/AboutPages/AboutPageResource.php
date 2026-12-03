<?php

namespace App\Filament\Resources\AboutPages;

use App\Filament\Resources\AboutPages\Pages\EditAboutPage;
use App\Models\AboutPage;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class AboutPageResource extends Resource
{
    use \App\Filament\Concerns\BlocksDemoUserDeletes;

    protected static ?string $model = AboutPage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInformationCircle;

    protected static string|UnitEnum|null $navigationGroup = 'Páginas';

    protected static ?string $navigationLabel = 'Sobre nós';

    protected static ?string $modelLabel = 'página Sobre nós';

    protected static ?string $pluralModelLabel = 'página Sobre nós';

    protected static ?int $navigationSort = 1;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        $languages = ['pt' => 'Português', 'fr' => 'Français', 'en' => 'English'];

        $tabs = [];

        foreach ($languages as $l => $label) {
            $tabs[] = Tab::make($label)->schema([
                Section::make('Introdução e "Quem somos"')->schema([
                    Textarea::make("content.{$l}.lead")->label('Texto de introdução (no cabeçalho azul)')->rows(2),
                    TextInput::make("content.{$l}.who_title")->label('Título "Quem somos"'),
                    Textarea::make("content.{$l}.who_text")
                        ->label('Texto "Quem somos"')
                        ->rows(6)
                        ->helperText('Separe os parágrafos com uma linha em branco.'),
                    Textarea::make("content.{$l}.mission_text")->label('Missão')->rows(2),
                    Textarea::make("content.{$l}.vision_text")->label('Visão')->rows(2),
                ]),

                Section::make('Valores')->collapsible()->schema([
                    TextInput::make("content.{$l}.values_title")->label('Título da secção'),
                    Repeater::make("content.{$l}.values")
                        ->label('Valores')
                        ->schema([
                            TextInput::make('title')->label('Valor')->required(),
                            Textarea::make('text')->label('Descrição')->rows(2),
                        ])
                        ->columns(2)
                        ->reorderableWithButtons()
                        ->collapsible()
                        ->itemLabel(fn (array $state) => $state['title'] ?? null)
                        ->defaultItems(0)
                        ->addActionLabel('Adicionar valor'),
                ]),

                Section::make('História')->collapsible()->schema([
                    TextInput::make("content.{$l}.history_title")->label('Título da secção'),
                    Repeater::make("content.{$l}.history")
                        ->label('Etapas')
                        ->schema([
                            TextInput::make('year')->label('Ano')->helperText('Use [ano] até ter a data real.'),
                            Textarea::make('text')->label('Descrição')->rows(2),
                        ])
                        ->columns(2)
                        ->reorderableWithButtons()
                        ->collapsible()
                        ->itemLabel(fn (array $state) => $state['year'] ?? null)
                        ->defaultItems(0)
                        ->addActionLabel('Adicionar etapa'),
                ]),

                Section::make('Onde trabalhamos')->collapsible()->schema([
                    TextInput::make("content.{$l}.where_title")
                        ->label('Título da secção')
                        ->helperText('As regiões, áreas e números vêm de Configuração.'),
                ]),

                Section::make('Equipa')->collapsible()->schema([
                    TextInput::make("content.{$l}.team_title")->label('Título da secção'),
                    Repeater::make("content.{$l}.team")
                        ->label('Pessoas')
                        ->schema([
                            TextInput::make('name')->label('Nome')->helperText('Organização fictícia: use [Nome Apelido].'),
                            TextInput::make('role')->label('Cargo')->required(),
                        ])
                        ->columns(2)
                        ->reorderableWithButtons()
                        ->collapsible()
                        ->itemLabel(fn (array $state) => $state['role'] ?? null)
                        ->defaultItems(0)
                        ->addActionLabel('Adicionar pessoa'),
                ]),

                Section::make('Órgãos sociais')->collapsible()->schema([
                    Repeater::make("content.{$l}.governance")
                        ->label('Órgãos')
                        ->schema([
                            TextInput::make('title')->label('Órgão')->required(),
                            Textarea::make('text')->label('Descrição')->rows(2),
                        ])
                        ->columns(2)
                        ->reorderableWithButtons()
                        ->collapsible()
                        ->itemLabel(fn (array $state) => $state['title'] ?? null)
                        ->defaultItems(0)
                        ->addActionLabel('Adicionar órgão'),
                ]),
            ]);
        }

        return $schema->components([
            Tabs::make('Línguas')
                ->tabs($tabs)
                ->columnSpanFull(),

            Section::make('Imagem de "Quem somos"')
                ->columnSpanFull()
                ->schema([
                    FileUpload::make('image')
                        ->label('')
                        ->image()
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->disk('public')
                        ->directory('about')
                        ->maxSize(4096)
                        ->helperText('Ilustração fictícia. Se ficar vazio, usa a ilustração padrão.'),
                ]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => EditAboutPage::route('/'),
        ];
    }
}