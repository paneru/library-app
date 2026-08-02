<?php

namespace App\Exceptions;

use Exception;

/**
 * Base class for business-rule violations.
 *
 * Rendering is handled centrally in bootstrap/app.php, so any exception
 * extending this class is turned into a flash redirect for web requests
 * and a JSON payload for API clients without further registration.
 */
abstract class DomainException extends Exception
{
    /**
     * The HTTP status code used when rendering this exception as JSON.
     */
    protected int $status = 422;

    /**
     * Get the HTTP status code for JSON responses.
     */
    public function status(): int
    {
        return $this->status;
    }
}
