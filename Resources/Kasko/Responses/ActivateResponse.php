<?php

namespace App\Integrations\InsonInsurance\Resources\Kasko\Responses;

use App\Integrations\Contracts\ResourceResponse;

use App\Integrations\InsonInsurance\DataObjects\Kasko\Policy;
use Illuminate\Http\Client\Response;

class ActivateResponse implements ResourceResponse
{
    public Policy $policy;

    public function __construct(Response $response)
    {
        $data = $response->object();
        $this->policy = new Policy(
          series:   data_get($data, 'polis_sery'),
          number:   data_get($data, 'polis_number'),
          link:   data_get($data, 'link')
        );
    }
}
