<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Osago\Responses;

use App\Integrations\Contracts\ResourceResponse;
use App\Integrations\InsonInsurance\DataObjects\Osago\CheckPolicyData;
use App\Integrations\InsonInsurance\DataObjects\Osago\StatusResponse;

class CheckPolicyResponse implements ResourceResponse
{
    public readonly StatusResponse $status;
    public readonly ?CheckPolicyData $data;

    public function __construct(
        StatusResponse $status,
        ?CheckPolicyData $data,
    ) {
        $this->status = $status;
        $this->data = $data;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            status: StatusResponse::fromArray($data['status'] ?? []),
            data: isset($data['data']) ? CheckPolicyData::fromArray($data['data']) : null,
        );
    }
}
