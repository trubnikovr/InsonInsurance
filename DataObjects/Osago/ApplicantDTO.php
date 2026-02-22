<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Osago;

use App\Integrations\Contracts\DataObject;

class ApplicantDTO implements DataObject
{
    public function __construct(
        public readonly ?ApplicantPersonDTO $person,
        public readonly ?OrganizationDTO $organization,
        public readonly ?int $residentOfUzb,
        public readonly ?int $citizenshipId,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            person: isset($data['person']) ? ApplicantPersonDTO::fromArray($data['person']) : null,
            organization: isset($data['organization']) ? OrganizationDTO::fromArray($data['organization']) : null,
            residentOfUzb: $data['residentOfUzb'] ?? null,
            citizenshipId: $data['citizenshipId'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'person' => $this->person?->toArray(),
            'organization' => $this->organization?->toArray(),
            'residentOfUzb' => $this->residentOfUzb,
            'citizenshipId' => $this->citizenshipId,
        ];
    }
}
