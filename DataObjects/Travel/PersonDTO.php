<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Travel;

use App\Integrations\Contracts\DataObject;

class PersonDTO implements DataObject
{
    public function __construct(
        public readonly string $passport_series,
        public readonly string $passport_number,
        public readonly string $birth_date,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            passport_series: $data['passport_series'],
            passport_number: $data['passport_number'],
            birth_date: $data['birth_date'],
        );
    }

    public function toArray(): array
    {
        return [
            'passport_series' => $this->passport_series,
            'passport_number' => $this->passport_number,
            'birth_date' => $this->birth_date,
        ];
    }
}
