<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Travel\Requests;

use App\Integrations\Contracts\ResourceRequest;

class PaymentRequest implements ResourceRequest
{
    public function __construct(
        public readonly int $contractID,
    ) {}

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'contractID' => $this->contractID,
        ];
    }

    public static function fromArray(array $data): ResourceRequest
    {
        // TODO: Implement fromArray() method.
    }

    public function validated(): static
    {
        // TODO: Implement validated() method.
    }
}
