<?php

namespace App\Models;

use Database\Factories\BookFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['author_id', 'title', 'isbn', 'published_year', 'total_copies'])]
class Book extends Model
{
    /** @use HasFactory<BookFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_year' => 'integer',
            'total_copies' => 'integer',
        ];
    }

    /**
     * The author who wrote this book.
     *
     * @return BelongsTo<Author, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    /**
     * Every loan ever recorded against this book.
     *
     * @return HasMany<Loan, $this>
     */
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    /**
     * Eager load the active loan count used by the availability helpers.
     *
     * @param  Builder<Book>  $query
     */
    public function scopeWithActiveLoanCount(Builder $query): void
    {
        $query->withCount([
            'loans as active_loans_count' => $this->constrainToActiveLoans(...),
        ]);
    }

    /**
     * Narrow a loans sub-query to loans that are still out.
     *
     * @param  Builder<Loan>  $loans
     */
    protected function constrainToActiveLoans(Builder $loans): void
    {
        $loans->active();
    }

    /**
     * Order books by title.
     *
     * @param  Builder<Book>  $query
     */
    public function scopeAlphabetical(Builder $query): void
    {
        $query->orderBy('title');
    }

    /**
     * Filter books by title, ISBN, or author name.
     *
     * @param  Builder<Book>  $query
     */
    public function scopeSearch(Builder $query, ?string $term): void
    {
        if (blank($term)) {
            return;
        }

        $query->where(function (Builder $query) use ($term): void {
            $query->where('title', 'like', "%{$term}%")
                ->orWhere('isbn', 'like', "%{$term}%")
                ->orWhereHas('author', fn (Builder $author) => $author->where('name', 'like', "%{$term}%"));
        });
    }

    /**
     * The number of copies currently checked out.
     */
    public function activeLoansCount(): int
    {
        return (int) ($this->active_loans_count ?? $this->loans()->active()->count());
    }

    /**
     * The number of copies a member could borrow right now.
     */
    public function availableCopies(): int
    {
        return max(0, $this->total_copies - $this->activeLoansCount());
    }

    /**
     * Determine whether at least one copy is on the shelf.
     */
    public function isAvailable(): bool
    {
        return $this->availableCopies() > 0;
    }

    public function hasActiveLoans(): bool
    {
        return $this->loans()->active()->exists();
    }

    /**
     * The number of physical copies held across the whole catalog.
     */
    public static function totalCopies(): int
    {
        return (int) static::sum('total_copies');
    }
}
