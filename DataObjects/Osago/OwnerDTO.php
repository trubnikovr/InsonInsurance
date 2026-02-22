<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Osago;

use App\Integrations\Contracts\DataObject;

class OwnerDTO implements DataObject
{
    public function __construct(
        public readonly ?OwnerPersonDTO $person,
        public readonly ?OrganizationDTO $organization,
        public readonly bool $applicantIsOwner,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            person: isset($data['person']) ? OwnerPersonDTO::fromArray($data['person']) : null,
            organization: isset($data['organization']) ? OrganizationDTO::fromArray($data['organization']) : null,
            applicantIsOwner: $data['applicantIsOwner'],
        );
    }

    public function toArray(): array
    {
        return [
            'person' => $this->person?->toArray(),
            'organization' => $this->organization?->toArray(),
            'applicantIsOwner' => $this->applicantIsOwner,
        ];
    }
}
