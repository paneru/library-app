<?php

namespace App\Http\Requests;

use App\Models\Book;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateBookRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'author_id' => ['required', 'integer', Rule::exists('authors', 'id')],
            'title' => ['required', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:20', Rule::unique('books', 'isbn')->ignore($this->book())],
            'published_year' => ['nullable', 'integer', 'min:1000', 'max:'.date('Y')],
            'total_copies' => ['required', 'integer', 'min:1', 'max:1000'],
        ];
    }

    /**
     * Get the "after" validation callables for the request.
     *
     * Copies that are currently checked out cannot be removed from the catalog.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->has('total_copies')) {
                    return;
                }

                $onLoan = $this->book()->activeLoansCount();

                if ($this->integer('total_copies') < $onLoan) {
                    $validator->errors()->add(
                        'total_copies',
                        "This book has {$onLoan} ".str('copy')->plural($onLoan)." currently on loan, so the total cannot be lower than that."
                    );
                }
            },
        ];
    }

    /**
     * The book being updated.
     */
    private function book(): Book
    {
        return $this->route('book');
    }
}
