<?php

namespace App\Filament\Resources\Albums;

use App\Filament\Resources\Albums\Pages\CreateAlbum;
use App\Filament\Resources\Albums\Pages\EditAlbum;
use App\Filament\Resources\Albums\Pages\ListAlbums;
use App\Models\Album;
use App\Models\Area;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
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
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use UnitEnum;

class AlbumResource extends Resource
{
    use \App\Filament\Concerns\BlocksDemoUserDeletes;

    protected static ?string $model = Album::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Conteúdo';

    protected static ?string $navigationLabel = 'Galeria';

    protected static ?string $modelLabel = 'álbum';

    protected static ?string $pluralModelLabel = 'álbuns';

    protected static ?int $navigationSort = 4;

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
                    ]),
                ]),

            Section::make('Detalhes')
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                    TextInput::make('slug')->required()->unique()->alphaDash(),
                    Select::make('area_id')
                        ->label('Área (opcional)')
                        ->relationship('area', 'slug')
                        ->getOptionLabelFromRecordUsing(fn (Area $record) => $record->translate('name', 'pt'))
                        ->preload(),
                    DatePicker::make('event_date')->label('Data')->default(now()),
                    Toggle::make('is_published')->label('Publicado')->default(true),
                ]),

            Section::make('Imagens')
                ->description('Ilustrações fictícias. Arraste para mudar a ordem; a primeira é a capa do álbum.')
                ->columnSpanFull()
                ->schema([
                    FileUpload::make('images')
                        ->label('')
                        ->image()
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->multiple()
                        ->reorderable()
                        ->appendFiles()
                        ->panelLayout('grid')
                        ->disk('public')
                        ->directory('gallery')
                        ->maxFiles(30)
                        ->maxSize(4096) // 4 MB por imagem
                        ->required(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('area'))
            ->defaultSort('event_date', 'desc')
            ->columns([
                ImageColumn::make('images')
                    ->label('Imagens')
                    ->disk('public')
                    ->square()
                    ->stacked()
                    ->limit(3)
                    ->limitedRemainingText(),
                TextColumn::make('title')
                    ->label('Título')
                    ->state(fn (Album $record) => $record->translate('title', 'pt'))
                    ->searchable(query: fn (Builder $query, string $search) => $query->where('title->pt', 'like', "%{$search}%"))
                    ->limit(50),
                TextColumn::make('area_id')
                    ->label('Área')
                    ->state(fn (Album $record) => $record->area?->translate('name', 'pt'))
                    ->placeholder('—'),
                TextColumn::make('event_date')->label('Data')->date('d/m/Y')->sortable(),
                IconColumn::make('is_published')->label('Publicado')->boolean(),
            ])
            ->filters([
                SelectFilter::make('area_id')
                    ->label('Área')
                    ->options(fn () => Area::orderBy('sort')->get()
                        ->mapWithKeys(fn (Area $area) => [$area->id => $area->translate('name', 'pt')])
                        ->all()),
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
            'index' => ListAlbums::route('/'),
            'create' => CreateAlbum::route('/create'),
            'edit' => EditAlbum::route('/{record}/edit'),
        ];
    }
}