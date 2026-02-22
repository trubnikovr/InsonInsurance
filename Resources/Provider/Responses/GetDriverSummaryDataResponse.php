<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Provider\Responses;

use App\Integrations\Contracts\ResourceResponse;
use App\Integrations\InsonInsurance\DataObjects\Provider\DriverSummaryData;
use App\Integrations\InsonInsurance\DataObjects\Provider\StatusResponse;

class GetDriverSummaryDataResponse implements ResourceResponse
{
    public readonly StatusResponse $status;
    public readonly ?DriverSummaryData $data;

    public function __construct(
        StatusResponse $status,
        ?DriverSummaryData $data,
    ) {
        $this->status = $status;
        $this->data = $data;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            status: StatusResponse::fromArray($data['status']?? []),
            data: isset($data['data']) ? DriverSummaryData::fromArray($data['data']) : null,
        );
    }
}
