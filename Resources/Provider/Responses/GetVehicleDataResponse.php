<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Provider\Responses;

use App\Integrations\Contracts\ResourceResponse;
use App\Integrations\InsonInsurance\DataObjects\Provider\StatusResponse;
use App\Integrations\InsonInsurance\DataObjects\Provider\VehicleData;

class GetVehicleDataResponse implements ResourceResponse
{
    public readonly StatusResponse $status;
    public readonly ?VehicleData $data;

    public function __construct(
        StatusResponse $status,
        ?VehicleData $data,
    ) {
        $this->status = $status;
        $this->data = $data;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            status: StatusResponse::fromArray($data['status']?? []),
            data: isset($data['data']) ? VehicleData::fromArray($data['data']) : null,
        );
    }
}
