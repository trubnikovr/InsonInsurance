<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Travel;

use App\Integrations\Contracts\DataObject;

class CalculatorCurrency implements DataObject
{
    public function __construct(
        public readonly float $premium,
        public readonly float $liability,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            premium: $data['premium'],
            liability: $data['liability'],
        );
    }

    public function toArray(): array
    {
        return [
            'premium' => $this->premium,
            'liability' => $this->liability,
        ];
    }
}
