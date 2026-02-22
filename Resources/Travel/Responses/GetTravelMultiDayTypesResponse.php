<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Travel\Responses;

use App\Integrations\Contracts\ResourceResponse;
use App\Integrations\InsonInsurance\DataObjects\Travel\TravelMultiDayType;

class GetTravelMultiDayTypesResponse implements ResourceResponse
{
    public readonly int $result;
    public readonly string $result_message;
    public readonly array $data;

    public function __construct(
        int $result,
        string $result_message,
        array $data,
    ) {
        $this->result = $result;
        $this->result_message = $result_message;
        $this->data = $data;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            result: $data['result'],
            result_message: $data['result_message'],
            data: array_map(fn (array $item) => TravelMultiDayType::fromArray($item), $data['data']),
        );
    }
}
