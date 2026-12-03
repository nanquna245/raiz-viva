<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    public const SUBJECTS = ['partnership', 'volunteering', 'donation', 'press', 'other'];

    protected $fillable = ['name', 'email', 'phone', 'subject', 'message', 'locale', 'ip', 'is_read'];

    protected function casts(): array
    {
        return ['is_read' => 'boolean'];
    }
}