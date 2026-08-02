<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Request;
// use Illuminate\Http\Response;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;


class BookHasActiveLoansException extends Exception
{
    /**
     * Render the exception as an HTTP response.
     */
    public function render(Request $request): RedirectResponse|Response
    {
        // Handle API/JSON requests gracefully
        if ($request->expectsJson()) {
            return response()->json([
                'message' => $this->getMessage(),
            ], 422);
        }

        // Web UI requests: redirect back with error flash message
        return back()->with('error', $this->getMessage());
    }
}
