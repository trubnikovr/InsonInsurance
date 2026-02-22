<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Osago;

use App\Integrations\Contracts\DataObject;

class PaymentPolicyData implements DataObject
{
    public function __construct(
        public readonly ?string $policySeries,
        public readonly ?int $policyNumber,
        public readonly ?string $policyUrl,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            policySeries: $data['policySeries'] ?? null,
            policyNumber: $data['policyNumber'] ?? null,
            policyUrl: $data['policyUrl'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'policySeries' => $this->policySeries,
            'policyNumber' => $this->policyNumber,
            'policyUrl' => $this->policyUrl,
        ];
    }
}
