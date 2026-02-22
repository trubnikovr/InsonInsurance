<?php

namespace App\Integrations\InsonInsurance\Resources\Provider\Responses;

use App\Integrations\Contracts\ResourceResponse;

use App\Integrations\InsonInsurance\DataObjects\Provider\VehicleInfo;
use App\Integrations\InsonInsurance\DataObjects\Provider\VehicleOwnerInfo;
use Illuminate\Http\Client\Response;

class VehicleResponse implements ResourceResponse
{
    public bool $result;

    public string|null $message;
    public VehicleInfo $vehicleInfo;
    public VehicleOwnerInfo $ownerInfo;

    /**
     * @param Response $response
     */
    public function __construct(Response $response)
    {
        $this->result = $response['result'] === 0;
        $this->message = $response['result_message'];
        $this->vehicleInfo = VehicleInfo::fromArray(
            data: (array) $response->object()
        );
        $this->ownerInfo = VehicleOwnerInfo::fromArray(
            data: (array) $response->object()
        );
    }
}
