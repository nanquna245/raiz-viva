<?php

namespace App\Filament\Resources\Areas;

use App\Filament\Resources\Areas\Pages\ManageAreas;
use App\Models\Area;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class AreaResource extends Resource
{
    use \App\Filament\Concerns\BlocksDemoUserDeletes;

    protected static ?string $model = Area::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static string|UnitEnum|null $navigationGroup = 'Configuração';

    protected static ?string $modelLabel = 'área';

    protected static ?string $pluralModelLabel = 'áreas';

    protected static ?int $navigationSort = 1;

       public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('Línguas')->tabs([
                Tab::make('PT')->schema([
                    TextInput::make('name.pt')->label('Nome (PT)')->required(),
                    Textarea::make('description.pt')->label('Descrição (PT)')->rows(2),
                ]),
                Tab::make('FR')->schema([
                    TextInput::make('name.fr')->label('Nom (FR)'),
                    Textarea::make('description.fr')->label('Description (FR)')->rows(2),
                ]),
                Tab::make('EN')->schema([
                    TextInput::make('name.en')->label('Name (EN)'),
                    Textarea::make('description.en')->label('Description (EN)')->rows(2),
                ]),
            ])->columnSpanFull(),
            TextInput::make('slug')->required()->unique()->alphaDash(),
            TextInput::make('icon')->label('Ícone')->placeholder('heroicon-o-academic-cap'),
            TextInput::make('sort')->label('Ordem')->numeric()->default(0),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                TextColumn::make('name')
                    ->label('Nome')
                    ->state(fn (Area $record) => $record->translate('name', 'pt')),
                TextColumn::make('slug'),
                TextColumn::make('projects_count')
                    ->label('Projetos')
                    ->counts('projects'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->hidden(fn (Area $record) => $record->projects()->exists()),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageAreas::route('/'),
        ];
    }
}