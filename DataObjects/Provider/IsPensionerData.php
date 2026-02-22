<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Provider;

use App\Integrations\Contracts\DataObject;

class IsPensionerData implements DataObject
{
    public function __construct(
        public readonly ?bool $isPensioner,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            isPensioner: $data['isPensioner'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'isPensioner' => $this->isPensioner,
        ];
    }
}
