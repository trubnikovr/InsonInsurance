<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Provider\Requests;

use App\Integrations\Contracts\ResourceRequest;

class CheckIfPersonIsDisabledRequest implements ResourceRequest
{
    public function __construct(
        public readonly string $pinfl,
    ) {}

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'pinfl' => $this->pinfl,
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
