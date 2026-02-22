<?php

namespace App\Integrations\InsonInsurance\DataObjects\Kasko;

use App\Integrations\Contracts\DataObject;
use Carbon\Carbon;

class Insurant implements DataObject
{
    /**
     * @param string $pinfl
     * @param string $passportSery
     * @param string $passportNumber
     * @param string $lastName
     * @param string $firstName
     * @param string $middleName
     * @param string $phone
     * @param int $regionId
     * @param int $districtId
     * @param string $address
     * @param Carbon $birthDate
     */
    public function __construct(
        public readonly string $pinfl,
        public readonly string $passportSery,
        public readonly string $passportNumber,
        public readonly string $lastName,
        public readonly string $firstName,
        public readonly string $middleName,
        public readonly string $phone,
        public readonly int    $regionId,
        public readonly int    $districtId,
        public readonly string $address,
        public readonly Carbon $birthDate
    ){}

    /**
     * @param array $data
     * @return Insurant
     */
    public static function fromArray(array $data): Insurant
    {
        return new self(
            pinfl: data_get($data, 'pinfl'),
            passportSery: data_get($data, 'passport_sery'),
            passportNumber: data_get($data, 'passport_number'),
            lastName: data_get($data, 'last_name'),
            firstName: data_get($data, 'first_name'),
            middleName: data_get($data, 'middle_name'),
            phone: data_get($data, 'phone'),
            regionId: intval(data_get($data, 'region_id')),
            districtId: intval(data_get($data, 'district_id')),
            address: data_get($data, 'address'),
            birthDate: Carbon::make(data_get($data, 'birth_date')),
        );
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'pinfl' => $this->pinfl,
            'passport_sery' => $this->passportSery,
            'passport_number' => $this->passportNumber,
            'last_name' => $this->lastName,
            'first_name' => $this->firstName,
            'middle_name' => $this->middleName,
            'phone' => substr($this->phone, -12),
            'region_id' => $this->regionId,
            'district_id' => $this->districtId,
            'address' => $this->address,
            'birth_date' => $this->birthDate->format('d.m.Y'),
        ];
    }
}
