<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Travel;

use App\Integrations\Contracts\DataObject;

class ApplicantDTO implements DataObject
{
    public function __construct(
        public readonly ?PersonDTO $person,
        public readonly string $phone,
        public readonly int $is_applicant_traveler,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            person: isset($data['person']) ? PersonDTO::fromArray($data['person']) : null,
            phone: $data['phone'],
            is_applicant_traveler: $data['is_applicant_traveler'],
        );
    }

    public function toArray(): array
    {
        return [
            'person' => $this->person?->toArray(),
            'phone' => substr($this->phone, -12),
            'is_applicant_traveler' => $this->is_applicant_traveler,
        ];
    }
}
