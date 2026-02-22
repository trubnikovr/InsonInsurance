<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Provider\Responses;

use App\Integrations\Contracts\ResourceResponse;
use App\Integrations\InsonInsurance\DataObjects\Provider\IsDisabledData;
use App\Integrations\InsonInsurance\DataObjects\Provider\StatusResponse;

class CheckIfPersonIsDisabledResponse implements ResourceResponse
{
    public readonly StatusResponse $status;
    public readonly ?IsDisabledData $data;

    public function __construct(
        StatusResponse $status,
        ?IsDisabledData $data,
    ) {
        $this->status = $status;
        $this->data = $data;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            status: StatusResponse::fromArray($data['status'] ?? []),
            data: isset($data['data']) ? IsDisabledData::fromArray($data['data']) : null,
        );
    }
}
