<?php

namespace App\Filament\Resources\ImpactStats;

use App\Filament\Resources\ImpactStats\Pages\ManageImpactStats;
use App\Models\ImpactStat;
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

class ImpactStatResource extends Resource
{
    use \App\Filament\Concerns\BlocksDemoUserDeletes;

    protected static ?string $model = ImpactStat::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static string|UnitEnum|null $navigationGroup = 'Configuração';

    protected static ?string $navigationLabel = 'Números de impacto';

    protected static ?string $modelLabel = 'número de impacto';

    protected static ?string $pluralModelLabel = 'números de impacto';

    protected static ?int $navigationSort = 0;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('value')
                ->label('Valor')
                ->required()
                ->maxLength(50)
                ->helperText('Mantenha o marcador (ex.: [0 000]) até ter o número real e verificado.'),
            TextInput::make('key')
                ->label('Chave interna')
                ->required()
                ->unique()
                ->alphaDash(),
            Tabs::make('Legenda')->tabs([
                Tab::make('PT')->schema([
                    TextInput::make('label.pt')->label('Legenda (PT)')->required(),
                ]),
                Tab::make('FR')->schema([
                    TextInput::make('label.fr')->label('Légende (FR)'),
                ]),
                Tab::make('EN')->schema([
                    TextInput::make('label.en')->label('Label (EN)'),
                ]),
            ])->columnSpanFull(),
            TextInput::make('sort')->label('Ordem')->numeric()->default(0),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                TextColumn::make('value')
                    ->label('Valor')
                    ->weight('bold')
                    ->color('warning'),
                TextColumn::make('label')
                    ->label('Legenda')
                    ->state(fn (ImpactStat $record) => $record->translate('label', 'pt')),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageImpactStats::route('/'),
        ];
    }
}