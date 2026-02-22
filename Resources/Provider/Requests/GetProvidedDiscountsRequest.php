<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Provider\Requests;

use App\Integrations\Contracts\ResourceRequest;

class GetProvidedDiscountsRequest implements ResourceRequest
{
    public function __construct(
        public readonly string $pinfl,
        public readonly string $govNumber,
    ) {}

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'pinfl' => $this->pinfl,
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
