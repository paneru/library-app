<?php

namespace App\Models;

use Database\Factories\AuthorFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'bio'])]
class Author extends Model
{
    /** @use HasFactory<AuthorFactory> */
    use HasFactory;

    /**
     * The books written by this author.
     *
     * @return HasMany<Book, $this>
     */
    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }

    /**
     * Eager load the book count used by the catalog listing.
     *
     * @param  Builder<Author>  $query
     */
    public function scopeWithBookCount(Builder $query): void
    {
        $query->withCount('books');
    }

    /**
     * Order authors by name.
     *
     * @param  Builder<Author>  $query
     */
    public function scopeAlphabetical(Builder $query): void
    {
        $query->orderBy('name');
    }

    /**
     * The number of books credited to this author.
     */
    public function booksCount(): int
    {
        return (int) ($this->books_count ?? $this->books()->count());
    }

    /**
     * Determine whether any book still credits this author.
     */
    public function hasBooks(): bool
    {
        return $this->books()->exists();
    }
}
