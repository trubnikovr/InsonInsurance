<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Provider\Requests;

use App\Integrations\Contracts\ResourceRequest;

class GetVehicleByTPassGNumberRequest implements ResourceRequest
{
    public function __construct(
        public readonly string $techPassportSeria,
        public readonly string $techPassportNumber,
        public readonly string $govNumber,
    ) {}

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

    public static function fromArray(array $data): ResourceRequest
    {
        // TODO: Implement fromArray() method.
    }

    public function validated(): static
    {
        return $this;
    }
}
