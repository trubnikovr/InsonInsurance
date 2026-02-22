<?php

namespace App\Integrations\InsonInsurance\Resources\Provider\Requests;

use App\Integrations\Contracts\ResourceRequest;
use Illuminate\Support\Carbon;

class PersonByBirthdateRequest implements ResourceRequest
{
    /**
     * @param string $birthdate
     * @param string $passportSeries
     * @param string $passportNumber
     */
    public function __construct(
        private readonly string $birthdate,
        private readonly string $passportSeries,
        private readonly string $passportNumber,
    ) {}

    /**
     * @param array $data
     * @return PersonRequest
     */
    public static function fromArray(array $data): PersonByBirthdateRequest
    {
        return new self(
            birthdate: data_get($data, 'birthDate'),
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
            'birthDate' => Carbon::make($this->birthdate)->format('Y-m-d'),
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

