<?php

namespace App\Filament\Resources\Documents;

use App\Filament\Resources\Documents\Pages\ManageDocuments;
use App\Models\Document;
use App\Models\DocumentCategory;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class DocumentResource extends Resource
{
    use \App\Filament\Concerns\BlocksDemoUserDeletes;

    protected static ?string $model = Document::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|UnitEnum|null $navigationGroup = 'Conteúdo';

    protected static ?string $modelLabel = 'documento';

    protected static ?string $pluralModelLabel = 'documentos';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('Línguas')->tabs([
                Tab::make('Português')->schema([
                    TextInput::make('title.pt')->label('Título')->required()->maxLength(255),
                    Textarea::make('description.pt')->label('Descrição')->rows(2),
                ]),
                Tab::make('Français')->schema([
                    TextInput::make('title.fr')->label('Titre')->maxLength(255),
                    Textarea::make('description.fr')->label('Description')->rows(2),
                ]),
                Tab::make('English')->schema([
                    TextInput::make('title.en')->label('Title')->maxLength(255),
                    Textarea::make('description.en')->label('Description')->rows(2),
                ]),
            ])->columnSpanFull(),

            Select::make('document_category_id')
                ->label('Categoria')
                ->relationship('category', 'slug')
                ->getOptionLabelFromRecordUsing(fn (DocumentCategory $record) => $record->translate('name', 'pt'))
                ->preload()
                ->required(),
            TextInput::make('year')
                ->label('Ano')
                ->numeric()
                ->minValue(2000)
                ->maxValue(2100)
                ->default(now()->year),
            FileUpload::make('file')
                ->label('Ficheiro PDF')
                ->disk('public')
                ->directory('documents')
                ->acceptedFileTypes(['application/pdf'])
                ->maxSize(10240) // 10 MB
                ->storeFileNamesIn('file_name')
                ->downloadable()
                ->required()
                ->columnSpanFull(),
            Toggle::make('is_published')->label('Publicado')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('category'))
            ->defaultSort('year', 'desc')
            ->columns([
                TextColumn::make('title')
                    ->label('Título')
                    ->state(fn (Document $record) => $record->translate('title', 'pt'))
                    ->searchable(query: fn (Builder $query, string $search) => $query->where('title->pt', 'like', "%{$search}%"))
                    ->limit(50),
                TextColumn::make('document_category_id')
                    ->label('Categoria')
                    ->state(fn (Document $record) => $record->category?->translate('name', 'pt'))
                    ->badge(),
                TextColumn::make('year')->label('Ano')->sortable(),
                TextColumn::make('file_name')
                    ->label('Ficheiro')
                    ->icon(Heroicon::OutlinedArrowDownTray)
                    ->url(fn (Document $record) => $record->fileUrl())
                    ->openUrlInNewTab()
                    ->limit(30),
                IconColumn::make('is_published')->label('Publicado')->boolean(),
            ])
            ->filters([
                SelectFilter::make('document_category_id')
                    ->label('Categoria')
                    ->options(fn () => DocumentCategory::orderBy('sort')->get()
                        ->mapWithKeys(fn (DocumentCategory $c) => [$c->id => $c->translate('name', 'pt')])
                        ->all()),
                TernaryFilter::make('is_published')->label('Publicado'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageDocuments::route('/'),
        ];
    }
}