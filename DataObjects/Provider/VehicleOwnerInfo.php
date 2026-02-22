<?php

namespace App\Integrations\InsonInsurance\DataObjects\Provider;

use App\Integrations\Contracts\DataObject;

class VehicleOwnerInfo implements DataObject
{
    public function __construct(
        public readonly string $fy,
        public readonly string $orgname,
        public readonly string $lastName,
        public readonly string $firstName,
        public readonly string $middleName,
        public readonly  string $pinfl,
        public readonly string|null $inn = null
    ) {}

    public static function fromArray(array $data): VehicleOwnerInfo {
        return new self(
            fy: data_get($data, 'fy'),
            orgname: data_get($data, 'orgname'),
            lastName: data_get($data, 'last_name'),
            firstName: data_get($data, 'first_name'),
            middleName: data_get($data, 'middle_name'),
            pinfl: data_get($data, 'pinfl'),
            inn: data_get($data, 'inn'),
        );
    }

    public function toArray(): array {
        return [
            'fy' => $this->fy,
            'orgname' => $this->orgname,
            'last_name' => $this->lastName,
            'first_name' => $this->firstName,
            'middle_name' => $this->middleName,
            'pinfl' => $this->pinfl,
            'inn' => $this->inn
        ];
    }
}

