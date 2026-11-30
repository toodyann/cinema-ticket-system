<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Movie extends Model
{
    protected $fillable = ['title', 'genre', 'synopsis', 'published'];

    protected function casts(): array
    {
        return ['published' => 'boolean'];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('published', true);
    }

    public function scopeInGenre(Builder $query, ?string $genre): Builder
    {
        return $query->when($genre !== null, fn (Builder $movies) => $movies->where('genre', $genre));
    }

    public function scopeAlphabetical(Builder $query): Builder
    {
        return $query->orderBy('title')->orderBy('id');
    }

    public function upcomingScreenings(): HasMany
    {
        return $this->hasMany(Screening::class)
            ->upcoming();
    }
}
