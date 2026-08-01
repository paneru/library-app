<?php

namespace App\Http\Requests;

use App\Models\Book;
use App\Models\Member;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreLoanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * The due date is never accepted from input; it is derived at checkout
     * from the configured loan period.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'book_id' => ['required', 'integer', Rule::exists('books', 'id')],
            'member_id' => ['required', 'integer', Rule::exists('members', 'id')],
        ];
    }

    /**
     * Get custom attribute names for validation errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'book_id' => 'book',
            'member_id' => 'member',
        ];
    }

    /**
     * Get the "after" validation callables for the request.
     *
     * Enforces the two lending rules: a copy must be on the shelf, and the
     * member must be under the borrowing limit.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $book = Book::find($this->integer('book_id'));

                if ($book !== null && ! $book->isAvailable()) {
                    $validator->errors()->add(
                        'book_id',
                        'Every copy of this book is currently on loan.'
                    );
                }

                $member = Member::find($this->integer('member_id'));

                if ($member !== null && $member->hasReachedLoanLimit()) {
                    $limit = config('library.max_active_loans_per_member');

                    $validator->errors()->add(
                        'member_id',
                        "{$member->name} already has the maximum of {$limit} books on loan."
                    );
                }
            },
        ];
    }
}
