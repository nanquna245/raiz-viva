<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Quem pode entrar no painel /admin.
     * Sem esta função, o Filament bloqueia todos em produção (APP_ENV=production).
     * Não há registo público: os utilizadores só são criados com `php artisan make:filament-user`.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return filled($this->email) && filled($this->password);
    }

    /** Utilizador de demonstração (config/site.php → demo_email). */
    public function isDemo(): bool
    {
        return filled(config('site.demo_email'))
            && strcasecmp((string) $this->email, (string) config('site.demo_email')) === 0;
    }
}
