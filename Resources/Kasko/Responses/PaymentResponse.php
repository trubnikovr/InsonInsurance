<?php

namespace App\Integrations\InsonInsurance\Resources\Kasko\Responses;

use App\Integrations\Contracts\ResourceResponse;

use Illuminate\Http\Client\Response;

class PaymentResponse implements ResourceResponse
{
    public $click;

    public $payme;

    public function __construct(Response $response)
    {
        $this->payme = $response->object()->payme;
        $this->click = $response->object()->click;
    }
}
