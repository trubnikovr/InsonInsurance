<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Provider\Responses;

use App\Integrations\Contracts\ResourceResponse;
use App\Integrations\InsonInsurance\DataObjects\Provider\PersonData;
use App\Integrations\InsonInsurance\DataObjects\Provider\StatusResponse;

class GetPersonDataResponse implements ResourceResponse
{
    public readonly StatusResponse $status;
    public readonly ?PersonData $data;

    public function __construct(
        StatusResponse $status,
        ?PersonData $data,
    ) {
        $this->status = $status;
        $this->data = $data;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            status: StatusResponse::fromArray($data['status'] ?? []),
            data: isset($data['data']) ? PersonData::fromArray($data['data']) : null,
        );
    }
}
