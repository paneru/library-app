<?php

namespace App\Models;

use Database\Factories\MemberFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'email', 'phone', 'joined_at'])]
class Member extends Model
{
    /** @use HasFactory<MemberFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'joined_at' => 'date',
        ];
    }

    /**
     * Every loan ever taken out by this member.
     *
     * @return HasMany<Loan, $this>
     */
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    /**
     * Eager load the active loan count used by the borrowing limit.
     *
     * @param  Builder<Member>  $query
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
     * Order members by name.
     *
     * @param  Builder<Member>  $query
     */
    public function scopeAlphabetical(Builder $query): void
    {
        $query->orderBy('name');
    }

    /**
     * The number of books this member currently has out.
     */
    public function activeLoansCount(): int
    {
        return (int) ($this->active_loans_count ?? $this->loans()->active()->count());
    }

    /**
     * Determine whether this member still has a book out.
     */
    public function hasActiveLoans(): bool
    {
        return $this->loans()->active()->exists();
    }

    /**
     * Determine whether this member has reached the borrowing limit.
     */
    public function hasReachedLoanLimit(): bool
    {
        return $this->activeLoansCount() >= config('library.max_active_loans_per_member');
    }
}
