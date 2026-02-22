<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Provider;

use App\Integrations\Contracts\DataObject;

class ProvidedDiscountData implements DataObject
{
    public function __construct(
        public readonly ?string $policy,
        public readonly ?string $govNumber,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            policy: $data['policy'] ?? null,
            govNumber: $data['govNumber'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'policy' => $this->policy,
            'govNumber' => $this->govNumber,
        ];
    }
}
