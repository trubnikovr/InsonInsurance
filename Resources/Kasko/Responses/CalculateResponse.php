<?php

namespace App\Integrations\InsonInsurance\Resources\Kasko\Responses;

use App\Integrations\Contracts\ResourceResponse;
use App\Integrations\InsonInsurance\DataObjects\Kasko\Plan;
use Illuminate\Http\Client\Response;

class CalculateResponse implements ResourceResponse
{
    public int $result;
    public string $resultMessage;

    public int $liability;

    public array $plans;

    /**
     * @param Response $response
     */
    public function __construct(Response $response)
    {
        $data = $response->object();
        $this->result = data_get($data, 'result');
        $this->resultMessage = data_get($data, 'result_message');
        $this->liability = data_get($data, 'price_of_car');
        $this->plans = array_map(
            callback: fn($plan) => Plan::fromArray(
                data: $plan
            ),
            array: $response->collect('plans')->toArray()
        );
    }
}
