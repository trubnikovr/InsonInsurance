<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Travel\Responses;

use App\Integrations\Contracts\ResourceResponse;
use Illuminate\Http\Client\Response;

class GetPolicyResponse implements ResourceResponse
{
    public readonly Response $response;

    public function __construct(
        Response $response
    ) {
        $this->response = $response;
    }
}
