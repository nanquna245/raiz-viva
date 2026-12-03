<?php

namespace App\Filament\Resources\Posts;

use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Posts\Pages\EditPost;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Models\Area;
use App\Models\Post;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use UnitEnum;

class PostResource extends Resource
{
    use \App\Filament\Concerns\BlocksDemoUserDeletes;

    protected static ?string $model = Post::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static string|UnitEnum|null $navigationGroup = 'Conteúdo';

    protected static ?string $modelLabel = 'notícia';

    protected static ?string $pluralModelLabel = 'notícias';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Conteúdo')
                ->description('Português obrigatório. Francês e inglês são opcionais (se vazios, mostra-se o PT).')
                ->columnSpanFull()
                ->schema([
                    Tabs::make('Línguas')->tabs([
                        Tab::make('Português')->schema([
                            TextInput::make('title.pt')
                                ->label('Título')
                                ->required()
                                ->maxLength(255)
                                ->live(onBlur: true)
                                ->afterStateUpdated(function (Set $set, ?string $state, string $operation) {
                                    if ($operation === 'create') {
                                        $set('slug', Str::slug($state ?? ''));
                                    }
                                }),
                            Textarea::make('excerpt.pt')->label('Resumo')->rows(3),
                            RichEditor::make('body.pt')->label('Texto'),
                        ]),
                        Tab::make('Français')->schema([
                            TextInput::make('title.fr')->label('Titre')->maxLength(255),
                            Textarea::make('excerpt.fr')->label('Résumé')->rows(3),
                            RichEditor::make('body.fr')->label('Texte'),
                        ]),
                        Tab::make('English')->schema([
                            TextInput::make('title.en')->label('Title')->maxLength(255),
                            Textarea::make('excerpt.en')->label('Summary')->rows(3),
                            RichEditor::make('body.en')->label('Text'),
                        ]),
                    ]),
                ]),

            Section::make('Detalhes')
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                    TextInput::make('slug')
                        ->required()
                        ->unique()
                        ->alphaDash()
                        ->helperText('Usado no endereço da notícia.'),
                    Select::make('area_id')
                        ->label('Área (opcional)')
                        ->relationship('area', 'slug')
                        ->getOptionLabelFromRecordUsing(fn (Area $record) => $record->translate('name', 'pt'))
                        ->preload(),
                    DateTimePicker::make('published_at')
                        ->label('Data de publicação')
                        ->default(now())
                        ->helperText('Com data futura, a notícia só aparece no site nesse dia.'),
                    Toggle::make('is_published')->label('Publicada')->default(true),
                    FileUpload::make('image')
                        ->label('Imagem (ilustração)')
                        ->image()
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->maxSize(4096)
                        ->disk('public')
                        ->directory('posts')
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('area'))
            ->defaultSort('published_at', 'desc')
            ->columns([
                ImageColumn::make('image')->label('')->disk('public')->square(),
                TextColumn::make('title')
                    ->label('Título')
                    ->state(fn (Post $record) => $record->translate('title', 'pt'))
                    ->searchable(query: fn (Builder $query, string $search) => $query->where('title->pt', 'like', "%{$search}%"))
                    ->limit(50),
                TextColumn::make('area_id')
                    ->label('Área')
                    ->state(fn (Post $record) => $record->area?->translate('name', 'pt'))
                    ->placeholder('—'),
                TextColumn::make('published_at')
                    ->label('Publicação')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                IconColumn::make('is_published')->label('Publicada')->boolean(),
            ])
            ->filters([
                SelectFilter::make('area_id')
                    ->label('Área')
                    ->options(fn () => Area::orderBy('sort')->get()
                        ->mapWithKeys(fn (Area $area) => [$area->id => $area->translate('name', 'pt')])
                        ->all()),
                TernaryFilter::make('is_published')->label('Publicada'),
            ])
            ->recordActions([
                EditAction::make(),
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
            'index' => ListPosts::route('/'),
            'create' => CreatePost::route('/create'),
            'edit' => EditPost::route('/{record}/edit'),
        ];
    }
}