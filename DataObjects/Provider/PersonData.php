<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Provider;

use App\Integrations\Contracts\DataObject;

class PersonData implements DataObject
{
    public function __construct(
        public readonly ?string $pinfl,
        public readonly ?string $document,
        public readonly ?string $lastNameLatin,
        public readonly ?string $firstNameLatin,
        public readonly ?string $middleNameLatin,
        public readonly ?string $lastNameEng,
        public readonly ?string $firstNameEng,
        public readonly ?string $birthDate,
        public readonly ?string $birthPlace,
        public readonly ?string $birthCountry,
        public readonly ?int $gender,
        public readonly ?string $issuedBy,
        public readonly ?string $startDate,
        public readonly ?string $endDate,
        public readonly ?int $regionId,
        public readonly ?int $districtId,
        public readonly ?string $address,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            pinfl: $data['pinfl'] ?? null,
            document: $data['document'] ?? null,
            lastNameLatin: $data['lastNameLatin'] ?? null,
            firstNameLatin: $data['firstNameLatin'] ?? null,
            middleNameLatin: $data['middleNameLatin'] ?? null,
            lastNameEng: $data['lastNameEng'] ?? null,
            firstNameEng: $data['firstNameEng'] ?? null,
            birthDate: $data['birthDate'] ?? null,
            birthPlace: $data['birthPlace'] ?? null,
            birthCountry: $data['birthCountry'] ?? null,
            gender: $data['gender'] ?? null,
            issuedBy: $data['issuedBy'] ?? null,
            startDate: $data['startDate'] ?? null,
            endDate: $data['endDate'] ?? null,
            regionId: $data['regionId'] ?? null,
            districtId: $data['districtId'] ?? null,
            address: $data['address'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'pinfl' => $this->pinfl,
            'document' => $this->document,
            'lastNameLatin' => $this->lastNameLatin,
            'firstNameLatin' => $this->firstNameLatin,
            'middleNameLatin' => $this->middleNameLatin,
            'lastNameEng' => $this->lastNameEng,
            'firstNameEng' => $this->firstNameEng,
            'birthDate' => $this->birthDate,
            'birthPlace' => $this->birthPlace,
            'birthCountry' => $this->birthCountry,
            'gender' => $this->gender,
            'issuedBy' => $this->issuedBy,
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
            'regionId' => $this->regionId,
            'districtId' => $this->districtId,
            'address' => $this->address,
        ];
    }
}
