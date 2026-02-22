<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Provider;

use App\Integrations\Contracts\DataObject;

class StatusResponse implements DataObject
{
    public function __construct(
        public readonly ?string $message,
        public readonly ?array $errors,
        public readonly ?int $errorCode,
    ) {}

    public static function fromArray(?array $data): self
    {
        return new self(
            message: $data['message'] ?? null,
            errors: $data['errors'] ?? null,
            errorCode: $data['errorCode'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'message' => $this->message,
            'errors' => $this->errors,
            'errorCode' => $this->errorCode,
        ];
    }
}
