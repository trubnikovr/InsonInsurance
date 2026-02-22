<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Provider\Responses;

use App\Integrations\Contracts\ResourceResponse;
use App\Integrations\InsonInsurance\DataObjects\Provider\GtkVehicleData;
use App\Integrations\InsonInsurance\DataObjects\Provider\StatusResponse;

class GetGtkVehicleDataResponse implements ResourceResponse
{
    public readonly StatusResponse $status;
    public readonly ?GtkVehicleData $data;

    public function __construct(
        StatusResponse $status,
        ?GtkVehicleData $data,
    ) {
        $this->status = $status;
        $this->data = $data;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            status: StatusResponse::fromArray($data['status'] ?? []),
            data: isset($data['data']) ? GtkVehicleData::fromArray($data['data']) : null,
        );
    }
}
