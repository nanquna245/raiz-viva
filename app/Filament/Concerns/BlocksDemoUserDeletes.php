<?php

namespace App\Filament\Concerns;

use Illuminate\Database\Eloquent\Model;

/**
 * O utilizador de demonstração pode criar e editar, mas não pode apagar.
 */
trait BlocksDemoUserDeletes
{
    protected static function isDemoUser(): bool
    {
        return (bool) auth()->user()?->isDemo();
    }

    public static function canDelete(Model $record): bool
    {
        return ! static::isDemoUser() && parent::canDelete($record);
    }

    public static function canDeleteAny(): bool
    {
        return ! static::isDemoUser() && parent::canDeleteAny();
    }

    public static function canForceDelete(Model $record): bool
    {
        return ! static::isDemoUser() && parent::canForceDelete($record);
    }

    public static function canForceDeleteAny(): bool
    {
        return ! static::isDemoUser() && parent::canForceDeleteAny();
    }
}
