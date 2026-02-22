<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Travel;

use App\Integrations\Contracts\DataObject;

class TravelerCalculatorData implements DataObject
{
    public function __construct(
        public readonly string $birth_date,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            birth_date: $data['birth_date'],
        );
    }

    public function toArray(): array
    {
        return [
            'birth_date' => $this->birth_date,
        ];
    }
}
