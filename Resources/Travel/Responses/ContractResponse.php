<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Travel\Responses;

use App\Integrations\Contracts\ResourceResponse;

class ContractResponse implements ResourceResponse
{
    public readonly int $result;
    public readonly string $result_message;
    public readonly int $contract_id;

    public function __construct(
        int $result,
        string $result_message,
        int $contract_id,
    ) {
        $this->result = $result;
        $this->result_message = $result_message;
        $this->contract_id = $contract_id;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            result: $data['result'],
            result_message: $data['result_message'],
            contract_id: $data['contract_id'],
        );
    }
}
