<?php

namespace App\Integrations\InsonInsurance\Resources\Kasko\Requests;

use App\Integrations\Contracts\ResourceRequest;

class ActivateRequest implements ResourceRequest
{
    public function __construct(
        public int $contractId
    ){}

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'contract_id' => $this->contractId
        ];
    }


    /**
     * @return $this
     */
    public function validated(): static
    {
        return $this;
    }

    public static function fromArray(array $data): ResourceRequest
    {
        // TODO: Implement fromArray() method.
    }
}
