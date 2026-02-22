<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Provider;

use App\Integrations\Contracts\DataObject;

class ProvidedDiscounts implements DataObject
{
    public function __construct(
        public readonly ?array $discounts,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            discounts: isset($data['discounts']) ? array_map(fn (array $item) => ProvidedDiscountData::fromArray($item), $data['discounts']) : null,
        );
    }

    public function toArray(): array
    {
        return [
            'discounts' => isset($this->discounts) ? array_map(fn (ProvidedDiscountData $discount) => $discount->toArray(), $this->discounts) : null,
        ];
    }
}
