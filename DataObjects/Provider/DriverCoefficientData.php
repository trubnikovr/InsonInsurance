<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Provider;

use App\Integrations\Contracts\DataObject;

class DriverCoefficientData implements DataObject
{
    public function __construct(
        public readonly ?float $coefficient,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            coefficient: $data['coefficient'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'coefficient' => $this->coefficient,
        ];
    }
}
