<?php
declare(strict_types=1);

namespace App\Exceptions;

abstract class ApiException extends \RuntimeException
{
    public function __construct(
        string $message,
        private readonly int $status,
        private readonly string $errorCode,
        private readonly array $fields = []
    ) {
        parent::__construct($message);
    }

    public function status(): int     { return $this->status; }
    public function errorCode(): string { return $this->errorCode; }
    public function fields(): array   { return $this->fields; }
}