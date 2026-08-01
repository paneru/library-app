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
