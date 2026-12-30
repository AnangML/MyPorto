<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Technology extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_technology');
    }

    /**
     * Two-letter monogram used for technology stack badges.
     */
    public function getInitialsAttribute(): string
    {
        $clean = preg_replace('/[^A-Za-z0-9]/', '', $this->name) ?? '';

        return $clean !== '' ? mb_strtoupper(mb_substr($clean, 0, 2)) : 'T';
    }
}
