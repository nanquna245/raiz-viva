<?php

namespace App\Filament\Resources\ContactMessages;

use App\Filament\Resources\ContactMessages\Pages\ManageContactMessages;
use App\Models\ContactMessage;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class ContactMessageResource extends Resource
{
    use \App\Filament\Concerns\BlocksDemoUserDeletes;

    protected static ?string $model = ContactMessage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static ?string $navigationLabel = 'Mensagens';

    protected static ?string $modelLabel = 'mensagem';

    protected static ?string $pluralModelLabel = 'mensagens';

    protected static ?int $navigationSort = 0;

    public static function canCreate(): bool
    {
        return false;
    }

    /** O utilizador de demonstração não vê as mensagens (podem conter dados pessoais reais). */
    public static function canViewAny(): bool
    {
        return ! static::isDemoUser() && parent::canViewAny();
    }

    /** Número de mensagens por ler, ao lado do menu. */
    public static function getNavigationBadge(): ?string
    {
        if (static::isDemoUser()) {
            return null;
        }

        $unread = ContactMessage::where('is_read', false)->count();

        return $unread > 0 ? (string) $unread : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'warning';
    }

    public static function subjectOptions(): array
    {
        return trans('site.contact.subjects', [], 'pt');
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('name')->label('Nome'),
            TextEntry::make('email')->label('E-mail')->copyable(),
            TextEntry::make('phone')->label('Telefone')->placeholder('—'),
            TextEntry::make('subject')
                ->label('Assunto')
                ->formatStateUsing(fn (?string $state) => static::subjectOptions()[$state] ?? $state),
            TextEntry::make('created_at')->label('Recebida em')->dateTime('d/m/Y H:i'),
            TextEntry::make('locale')->label('Língua do site')->badge(),
            TextEntry::make('message')
                ->label('Mensagem')
                ->columnSpanFull()
                ->extraAttributes(['style' => 'white-space: pre-line']),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                IconColumn::make('is_read')
                    ->label('')
                    ->icon(fn (bool $state) => $state ? 'heroicon-o-envelope-open' : 'heroicon-o-envelope')
                    ->color(fn (bool $state) => $state ? 'gray' : 'warning'),
                TextColumn::make('created_at')->label('Recebida')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('name')
                    ->label('Nome')
                    ->searchable()
                    ->weight(fn (ContactMessage $record) => $record->is_read ? null : 'bold'),
                TextColumn::make('email')->label('E-mail')->searchable()->copyable(),
                TextColumn::make('subject')
                    ->label('Assunto')
                    ->badge()
                    ->formatStateUsing(fn (?string $state) => static::subjectOptions()[$state] ?? $state),
                TextColumn::make('message')->label('Mensagem')->limit(60)->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_read')->label('Lida'),
                SelectFilter::make('subject')->label('Assunto')->options(static::subjectOptions()),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('toggleRead')
                    ->label(fn (ContactMessage $record) => $record->is_read ? 'Marcar como não lida' : 'Marcar como lida')
                    ->icon(fn (ContactMessage $record) => $record->is_read ? 'heroicon-o-envelope' : 'heroicon-o-envelope-open')
                    ->color('gray')
                    ->action(fn (ContactMessage $record) => $record->update(['is_read' => ! $record->is_read])),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('markRead')
                        ->label('Marcar como lidas')
                        ->icon('heroicon-o-envelope-open')
                        ->action(fn (Collection $records) => $records->each->update(['is_read' => true]))
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageContactMessages::route('/'),
        ];
    }
}