<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Provider\Responses;

use App\Integrations\Contracts\ResourceResponse;
use App\Integrations\InsonInsurance\DataObjects\Provider\ProvidedDiscounts;
use App\Integrations\InsonInsurance\DataObjects\Provider\StatusResponse;

class GetProvidedDiscountsDataResponse implements ResourceResponse
{
    public readonly StatusResponse $status;
    public readonly ?ProvidedDiscounts $data;

    public function __construct(
        StatusResponse $status,
        ?ProvidedDiscounts $data,
    ) {
        $this->status = $status;
        $this->data = $data;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            status: StatusResponse::fromArray($data['status']?? []),
            data: isset($data['data']) ? ProvidedDiscounts::fromArray($data['data']) : null,
        );
    }
}
