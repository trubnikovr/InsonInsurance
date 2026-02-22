<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Osago;

use App\Integrations\Contracts\DataObject;

class CreateContractData implements DataObject
{
    public function __construct(
        public readonly ?int $contractId,
        public readonly ?string $uuid,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            contractId: $data['contractId'] ?? null,
            uuid: $data['uuid'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'contractId' => $this->contractId,
            'uuid' => $this->uuid,
        ];
    }
}
