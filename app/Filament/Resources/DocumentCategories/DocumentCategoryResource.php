<?php

namespace App\Filament\Resources\DocumentCategories;

use App\Filament\Resources\DocumentCategories\Pages\ManageDocumentCategories;
use App\Models\DocumentCategory;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class DocumentCategoryResource extends Resource
{
    use \App\Filament\Concerns\BlocksDemoUserDeletes;

    protected static ?string $model = DocumentCategory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolderOpen;

    protected static string|UnitEnum|null $navigationGroup = 'Configuração';

    protected static ?string $modelLabel = 'categoria de documentos';

    protected static ?string $pluralModelLabel = 'categorias de documentos';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('Nome')->tabs([
                Tab::make('PT')->schema([
                    TextInput::make('name.pt')->label('Nome (PT)')->required(),
                ]),
                Tab::make('FR')->schema([
                    TextInput::make('name.fr')->label('Nom (FR)'),
                ]),
                Tab::make('EN')->schema([
                    TextInput::make('name.en')->label('Name (EN)'),
                ]),
            ])->columnSpanFull(),
            TextInput::make('slug')->required()->unique()->alphaDash(),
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
                    ->state(fn (DocumentCategory $record) => $record->translate('name', 'pt')),
                TextColumn::make('slug'),
                TextColumn::make('documents_count')
                    ->label('Documentos')
                    ->counts('documents'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->hidden(fn (DocumentCategory $record) => $record->documents()->exists()),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageDocumentCategories::route('/'),
        ];
    }
}