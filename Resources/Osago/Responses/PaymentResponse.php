<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Osago\Responses;

use App\Integrations\Contracts\ResourceResponse;
use App\Integrations\InsonInsurance\DataObjects\Osago\PaymentPolicyData;
use App\Integrations\InsonInsurance\DataObjects\Osago\StatusResponse;

class PaymentResponse implements ResourceResponse
{
    public readonly StatusResponse $status;
    public readonly ?PaymentPolicyData $data;

    public function __construct(
        StatusResponse $status,
        ?PaymentPolicyData $data,
    ) {
        $this->status = $status;
        $this->data = $data;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            status: StatusResponse::fromArray($data['status'] ?? []),
            data: isset($data['data']) ? PaymentPolicyData::fromArray($data['data']) : null,
        );
    }
}
