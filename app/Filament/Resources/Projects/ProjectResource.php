<?php

namespace App\Filament\Resources\Projects;

use App\Filament\Resources\Projects\Pages\CreateProject;
use App\Filament\Resources\Projects\Pages\EditProject;
use App\Filament\Resources\Projects\Pages\ListProjects;
use App\Models\Area;
use App\Models\Project;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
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
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use UnitEnum;

class ProjectResource extends Resource
{
    use \App\Filament\Concerns\BlocksDemoUserDeletes;

    protected static ?string $model = Project::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolder;

    protected static string|UnitEnum|null $navigationGroup = 'Conteúdo';

    protected static ?string $modelLabel = 'projeto';

    protected static ?string $pluralModelLabel = 'projetos';

    protected static ?int $navigationSort = 1;

    public static function statusOptions(): array
    {
        return [
            'planned' => 'Planeado',
            'ongoing' => 'Em curso',
            'completed' => 'Concluído',
        ];
    }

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
                            Textarea::make('summary.pt')->label('Resumo')->rows(3),
                            RichEditor::make('body.pt')->label('Texto'),
                        ]),
                        Tab::make('Français')->schema([
                            TextInput::make('title.fr')->label('Titre')->maxLength(255),
                            Textarea::make('summary.fr')->label('Résumé')->rows(3),
                            RichEditor::make('body.fr')->label('Texte'),
                        ]),
                        Tab::make('English')->schema([
                            TextInput::make('title.en')->label('Title')->maxLength(255),
                            Textarea::make('summary.en')->label('Summary')->rows(3),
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
                        ->helperText('Usado no endereço da página do projeto.'),
                    Select::make('area_id')
                        ->label('Área')
                        ->relationship('area', 'slug')
                        ->getOptionLabelFromRecordUsing(fn (Area $record) => $record->translate('name', 'pt'))
                        ->preload()
                        ->required(),
                    Select::make('regions')
                        ->label('Regiões')
                        ->relationship('regions', 'name')
                        ->multiple()
                        ->preload(),
                    Select::make('status')
                        ->label('Estado')
                        ->options(self::statusOptions())
                        ->default('ongoing')
                        ->required(),
                    DatePicker::make('start_date')->label('Início'),
                    DatePicker::make('end_date')->label('Fim'),
                    TextInput::make('beneficiaries')
                        ->label('Beneficiários')
                        ->default('[0 000]')
                        ->helperText('Marcador: substitua pelo número real.'),
                    FileUpload::make('image')
                        ->label('Imagem (ilustração)')
                        ->image()
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->maxSize(4096)
                        ->disk('public')
                        ->directory('projects'),
                    Toggle::make('is_featured')->label('Destaque na página inicial'),
                    Toggle::make('is_published')->label('Publicado')->default(true),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['area', 'regions']))
            ->defaultSort('created_at', 'desc')
            ->columns([
                ImageColumn::make('image')->label('')->disk('public')->square(),
                TextColumn::make('title')
                    ->label('Título')
                    ->state(fn (Project $record) => $record->translate('title', 'pt'))
                    ->searchable(query: fn (Builder $query, string $search) => $query->where('title->pt', 'like', "%{$search}%"))
                    ->limit(50),
                TextColumn::make('area_id')
                    ->label('Área')
                    ->state(fn (Project $record) => $record->area?->translate('name', 'pt')),
                TextColumn::make('regions.name')->label('Regiões')->badge(),
                TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => self::statusOptions()[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        'ongoing' => 'warning',
                        'completed' => 'success',
                        default => 'gray',
                    }),
                IconColumn::make('is_published')->label('Publicado')->boolean(),
            ])
            ->filters([
                SelectFilter::make('area_id')
                    ->label('Área')
                    ->options(fn () => Area::orderBy('sort')->get()
                        ->mapWithKeys(fn (Area $area) => [$area->id => $area->translate('name', 'pt')])
                        ->all()),
                SelectFilter::make('status')
                    ->label('Estado')
                    ->options(self::statusOptions()),
                SelectFilter::make('regions')
                    ->label('Região')
                    ->relationship('regions', 'name')
                    ->multiple()
                    ->preload(),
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
            'index' => ListProjects::route('/'),
            'create' => CreateProject::route('/create'),
            'edit' => EditProject::route('/{record}/edit'),
        ];
    }
}