<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\LoanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['book_id', 'member_id', 'borrowed_at', 'due_at', 'returned_at'])]
class Loan extends Model
{
    /** @use HasFactory<LoanFactory> */
    use HasFactory;

    /**
     * The status filters the loan listing accepts.
     *
     * @var list<string>
     */
    public const STATUS_FILTERS = ['active', 'overdue', 'returned', 'all'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'borrowed_at' => 'date',
            'due_at' => 'date',
            'returned_at' => 'date',
        ];
    }

    /**
     * The book that was borrowed.
     *
     * @return BelongsTo<Book, $this>
     */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * The member who borrowed the book.
     *
     * @return BelongsTo<Member, $this>
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Loans that have not been returned yet.
     *
     * @param  Builder<Loan>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->whereNull('returned_at');
    }

    /**
     * Loans that have been returned.
     *
     * @param  Builder<Loan>  $query
     */
    public function scopeReturned(Builder $query): void
    {
        $query->whereNotNull('returned_at');
    }

    /**
     * Active loans whose due date has already passed.
     *
     * @param  Builder<Loan>  $query
     */
    public function scopeOverdue(Builder $query): void
    {
        $query->active()->whereDate('due_at', '<', CarbonImmutable::today());
    }

    /**
     * Narrow the listing to a single status, defaulting to active loans.
     *
     * @param  Builder<Loan>  $query
     */
    public function scopeFilterByStatus(Builder $query, string $filter): void
    {
        match ($filter) {
            'overdue' => $query->overdue()->dueSoonest(),
            'returned' => $query->returned()->latestReturned(),
            'all' => $query->latestBorrowed(),
            default => $query->active()->dueSoonest(),
        };
    }

    /**
     * Eager load everything the loan listings display.
     *
     * @param  Builder<Loan>  $query
     */
    public function scopeWithDetails(Builder $query): void
    {
        $query->with(['book.author', 'member']);
    }

    /**
     * Eager load the book side only, for listings already scoped to a member.
     *
     * @param  Builder<Loan>  $query
     */
    public function scopeWithBookDetails(Builder $query): void
    {
        $query->with('book.author');
    }

    /**
     * Order by the earliest due date first.
     *
     * @param  Builder<Loan>  $query
     */
    public function scopeDueSoonest(Builder $query): void
    {
        $query->orderBy('due_at');
    }

    /**
     * Order by the most recently returned first.
     *
     * @param  Builder<Loan>  $query
     */
    public function scopeLatestReturned(Builder $query): void
    {
        $query->orderByDesc('returned_at');
    }

    /**
     * Order by the most recently borrowed first.
     *
     * @param  Builder<Loan>  $query
     */
    public function scopeLatestBorrowed(Builder $query): void
    {
        $query->orderByDesc('borrowed_at');
    }

    /**
     * Order loans that are still out ahead of returned ones, newest first.
     *
     * @param  Builder<Loan>  $query
     */
    public function scopeActiveFirst(Builder $query): void
    {
        $query->orderByRaw('returned_at is not null')->latestBorrowed();
    }

    /**
     * Resolve a user-supplied status filter to one the listing supports.
     */
    public static function normalizeStatusFilter(?string $filter): string
    {
        return in_array($filter, self::STATUS_FILTERS, true) ? $filter : 'active';
    }

    /**
     * Whether this loan is still out with the member.
     *
     * @return Attribute<bool, never>
     */
    protected function isActive(): Attribute
    {
        return Attribute::get(fn (): bool => $this->returned_at === null);
    }

    /**
     * Whether this loan is out and past its due date.
     *
     * @return Attribute<bool, never>
     */
    protected function isOverdue(): Attribute
    {
        return Attribute::get(fn (): bool => $this->is_active && $this->due_at->isBefore(CarbonImmutable::today()));
    }

    /**
     * How many days past the due date this loan is, or zero.
     *
     * @return Attribute<int, never>
     */
    protected function daysOverdue(): Attribute
    {
        return Attribute::get(fn (): int => $this->is_overdue
            ? (int) $this->due_at->diffInDays(CarbonImmutable::today())
            : 0);
    }

    /**
     * The fine owed on this loan at today's rate.
     *
     * @return Attribute<float, never>
     */
    protected function fine(): Attribute
    {
        return Attribute::get(fn (): float => round($this->days_overdue * config('library.fine_per_day'), 2));
    }
}
