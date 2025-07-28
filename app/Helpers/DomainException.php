<?php

namespace App\Helpers;

use Exception;

class DomainException extends Exception
{
    protected int $statusCode = 400;
    protected mixed $errors = null;

    public function __construct(string $message = '', int $statusCode = 400, mixed $errors = null)
    {
        $this->statusCode = $statusCode;
        $this->errors = $errors;
        parent::__construct($message);
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function getErrors(): mixed
    {
        return $this->errors;
    }
}
