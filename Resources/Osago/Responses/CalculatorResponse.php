<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Osago\Responses;

use App\Integrations\Contracts\ResourceResponse;
use App\Integrations\InsonInsurance\DataObjects\Osago\CalculatorData;
use App\Integrations\InsonInsurance\DataObjects\Osago\StatusResponse;

class CalculatorResponse implements ResourceResponse
{
    public readonly StatusResponse $status;
    public readonly ?CalculatorData $data;

    public function __construct(
        StatusResponse $status,
        ?CalculatorData $data,
    ) {
        $this->status = $status;
        $this->data = $data;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            status: StatusResponse::fromArray($data['status'] ?? []),
            data: isset($data['data']) ? CalculatorData::fromArray($data['data']) : null,
        );
    }
}
