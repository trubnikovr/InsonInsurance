<?php

namespace App\Integrations\InsonInsurance\DataObjects\Provider;

use App\Integrations\Contracts\DataObject;

class PersonInfo implements DataObject
{
    /**
     * @param string $pinfl
     * @param string $lastName
     * @param string $firstName
     * @param string $middleName
     * @param string $regionId
     * @param string $districtId
     * @param string $address
     * @param string $birthDate
     * @param string|null $lastNameEng
     * @param string|null $firstNameEng
     */
    public function __construct(
        public readonly string $pinfl,
        public readonly string $lastName,
        public readonly string $firstName,
        public readonly string $middleName,
        public readonly int $regionId,
        public readonly int $districtId,
        public readonly string $address,
        public readonly ?string $birthDate = null,
        public readonly string|null $lastNameEng = null,
        public readonly string|null $firstNameEng = null,
    ) {}

    /**
     * @param array $data
     * @return PersonInfo
     */
    public static function fromArray(array $data): PersonInfo {
        return new self(
            pinfl: data_get($data, 'pinfl'),
            lastName: data_get($data, 'last_name'),
            firstName: data_get($data, 'first_name'),
            middleName: data_get($data, 'middle_name'),
            regionId: intval(data_get($data, 'region_id')),
            districtId: intval(data_get($data, 'district_id')),
            address: data_get($data, 'address'),
            birthDate: data_get($data, 'birth_date'),
            lastNameEng: data_get($data, 'last_name_eng'),
            firstNameEng: data_get($data, 'first_name_eng')
        );
    }

    /**
     * @return array
     */
    public function toArray(): array {
        return [
            'pinfl' => $this->pinfl,
            'last_name' => $this->lastName,
            'first_name' => $this->firstName,
            'middle_name' => $this->middleName,
            'last_name_eng' => $this->lastNameEng,
            'first_name_eng' => $this->firstNameEng,
            'region_id' => $this->regionId,
            'district_id' => $this->districtId,
            'address' => $this->address,
            'birth_date' => $this->birthDate,
        ];
    }
}
