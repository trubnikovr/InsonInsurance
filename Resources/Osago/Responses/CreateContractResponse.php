<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Osago\Responses;

use App\Integrations\Contracts\ResourceResponse;
use App\Integrations\InsonInsurance\DataObjects\Osago\CreateContractData;
use App\Integrations\InsonInsurance\DataObjects\Osago\StatusResponse;

class CreateContractResponse implements ResourceResponse
{
    public readonly StatusResponse $status;
    public readonly ?CreateContractData $data;

    public function __construct(
        StatusResponse $status,
        ?CreateContractData $data,
    ) {
        $this->status = $status;
        $this->data = $data;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            status: StatusResponse::fromArray($data['status'] ?? []),
            data: isset($data['data']) ? CreateContractData::fromArray($data['data']) : null,
        );
    }
}
