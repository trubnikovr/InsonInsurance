<?php

namespace App\Integrations\InsonInsurance\Resources\Provider\Requests;

use App\Integrations\Contracts\ResourceRequest;

class PersonRequest implements ResourceRequest
{
    /**
     * @param string $pinfl
     * @param string $passportSeries
     * @param string $passportNumber
     */
    public function __construct(
        private readonly string $pinfl,
        private readonly string $passportSeries,
        private readonly string $passportNumber,
    ) {}

    /**
     * @param array $data
     * @return PersonRequest
     */
    public static function fromArray(array $data): PersonRequest
    {
        return new self(
            pinfl: data_get($data, 'pinfl'),
            passportSeries: data_get($data, 'passportSeries'),
            passportNumber: data_get($data, 'passportNumber'),
        );
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'pinfl' => $this->pinfl,
            'passportSeries' => $this->passportSeries,
            'passportNumber' => $this->passportNumber,
        ];
    }

    /**
     * @return $this
     */
    public function validated(): static
    {
        return $this;
    }
}

