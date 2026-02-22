<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Provider\Requests;

use App\Integrations\Contracts\ResourceRequest;

class GetOrganizationByINNRequest implements ResourceRequest
{
    public function __construct(
        public readonly string $inn,
    ) {}

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'inn' => $this->inn,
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
