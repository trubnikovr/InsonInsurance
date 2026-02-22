<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Provider\Requests;

use App\Integrations\Contracts\ResourceRequest;

class GetPersonByPINFLNonCitizenRequest implements ResourceRequest
{
    public function __construct(
        public readonly string $pinfl,
        public readonly string $passportSeries,
        public readonly string $passportNumber,
    ) {}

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

    public static function fromArray(array $data): ResourceRequest
    {
        // TODO: Implement fromArray() method.
    }

    public function validated(): static
    {
        return $this;
    }
}
