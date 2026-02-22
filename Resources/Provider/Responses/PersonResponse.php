<?php

namespace App\Integrations\InsonInsurance\Resources\Provider\Responses;

use App\Integrations\Contracts\ResourceResponse;
use App\Integrations\InsonInsurance\DataObjects\Provider\PersonInfo;
use Illuminate\Http\Client\Response;

class PersonResponse implements ResourceResponse
{
    public bool $result;
    public string|null $message;
    public PersonInfo $personInfo;

    /**
     * @param Response $response
     */
    public function __construct(Response $response)
    {
        $this->result = $response['result'] === 0;
        $this->message = $response['result_message'];
        $this->personInfo = PersonInfo::fromArray(
            data: (array) $response->object()
        );
    }
}


