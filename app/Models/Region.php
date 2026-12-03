<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Region extends Model
{
    protected $fillable = ['slug', 'name', 'sort'];

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class);
    }
}
