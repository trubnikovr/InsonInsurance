<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Provider\Responses;

use App\Integrations\Contracts\ResourceResponse;
use App\Integrations\InsonInsurance\DataObjects\Provider\OrganizationData;
use App\Integrations\InsonInsurance\DataObjects\Provider\StatusResponse;

class GetOrganizationDataResponse implements ResourceResponse
{
    public readonly StatusResponse $status;
    public readonly ?OrganizationData $data;

    public function __construct(
        StatusResponse $status,
        ?OrganizationData $data,
    ) {
        $this->status = $status;
        $this->data = $data;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            status: StatusResponse::fromArray($data['status'] ?? []),
            data: isset($data['data']) ? OrganizationData::fromArray($data['data']) : null,
        );
    }
}
