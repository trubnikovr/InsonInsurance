<?php

namespace App\Integrations\InsonInsurance\Resources\Kasko\Responses;

use App\Integrations\Contracts\ResourceResponse;
use Illuminate\Http\Client\Response;

class VehiclesResponse implements ResourceResponse
{
    public $vehicles;

    public function __construct(array $result)
    {
        $this->vehicles = $result;
    }


    public static function fromArray(array $result)
    {
        return new VehiclesResponse($result);
    }

}
