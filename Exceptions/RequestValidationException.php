<?php

namespace App\Integrations\InsonInsurance\Exceptions;

use App\Exceptions\BadRequestException;
use Throwable;

class RequestValidationException extends BadRequestException
{

    public function __construct(string $message = "", int $code = 0, ?Throwable $previous = null)
    {
        parent::__construct($message, 400, [], $previous);
    }
}
