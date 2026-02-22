<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Provider;

use App\Integrations\Contracts\DataObject;

class IsDisabledData implements DataObject
{
    public function __construct(
        public readonly ?bool $isDisabled,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            isDisabled: $data['isDisabled'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'isDisabled' => $this->isDisabled,
        ];
    }
}
