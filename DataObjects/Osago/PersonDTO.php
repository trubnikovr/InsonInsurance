<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Osago;

use App\Integrations\Contracts\DataObject;
use Illuminate\Support\Carbon;

class PersonDTO implements DataObject
{
    public function __construct(
        public readonly PassportDataDTO $passportData,
        public readonly FullNameDTO $fullName,
        public readonly string $phoneNumber,
        public readonly int $gender,
        public readonly string $birthDate,
        public readonly ?int $regionId,
        public readonly ?int $districtId,
        public readonly ?string $address,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            passportData: PassportDataDTO::fromArray($data['passportData']),
            fullName: FullNameDTO::fromArray($data['fullName']),
            phoneNumber: $data['phoneNumber'],
            gender: $data['gender'],
            birthDate: $data['birthDate'],
            regionId: $data['regionId'] ?? null,
            districtId: $data['districtId'] ?? null,
            address: $data['address'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'passportData' => $this->passportData->toArray(),
            'fullName' => $this->fullName->toArray(),
            'phoneNumber' => substr($this->phoneNumber, -12),
            'gender' => $this->gender,
            'birthDate' => Carbon::make($this->birthDate)->format('Y-m-d'),
            'regionId' => $this->regionId,
            'districtId' => $this->districtId,
            'address' => $this->address,
        ];
    }
}
