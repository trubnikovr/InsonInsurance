<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Osago\Requests;

use App\Integrations\Contracts\ResourceRequest;

class PaymentRequest implements ResourceRequest
{
    public function __construct(
        public readonly int $contractId,
    ) {}

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'contractId' => $this->contractId,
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
