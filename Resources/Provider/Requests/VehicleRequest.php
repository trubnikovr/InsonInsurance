<?php

namespace App\Integrations\InsonInsurance\Resources\Provider\Requests;

use App\Integrations\Contracts\ResourceRequest;

class VehicleRequest implements ResourceRequest
{
    /**
     * @param string $techPassportSeria
     * @param string $techPassportNumber
     * @param string $govNumber
     */
    public function __construct(
        private readonly string $techPassportSeria,
        private readonly string $techPassportNumber,
        private readonly string $govNumber,
    ) {}

    /**
     * @param array $data
     * @return VehicleRequest
     */
    public static function fromArray(array $data): VehicleRequest
    {
        return new self(
            techPassportSeria: data_get($data, 'techPassportSeria'),
            techPassportNumber: data_get($data, 'techPassportNumber'),
            govNumber: data_get($data, 'govNumber'),
        );
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'techPassportSeria' => $this->techPassportSeria,
            'techPassportNumber' => $this->techPassportNumber,
            'govNumber' => preg_replace('/\s+/', '', $this->govNumber),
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
