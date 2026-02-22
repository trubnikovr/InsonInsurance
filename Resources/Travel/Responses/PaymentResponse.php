<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Travel\Responses;

use App\Integrations\Contracts\ResourceResponse;
use App\Integrations\InsonInsurance\DataObjects\Travel\Policy;

class PaymentResponse implements ResourceResponse
{
    public readonly int $result;
    public readonly string $result_message;
    public readonly ?Policy $policy;
    public readonly ?string $link;

    public function __construct(
        int $result,
        string $result_message,
        ?Policy $policy,
        ?string $link,
    ) {
        $this->result = $result;
        $this->result_message = $result_message;
        $this->policy = $policy;
        $this->link = $link;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            result: $data['result'],
            result_message: $data['result_message'],
            policy: isset($data['policy']) ? Policy::fromArray($data['policy']) : null,
            link: $data['link'] ?? null,
        );
    }
}
