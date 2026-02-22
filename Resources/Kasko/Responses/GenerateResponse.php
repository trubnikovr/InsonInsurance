<?php

namespace App\Integrations\InsonInsurance\Resources\Kasko\Responses;

use App\Integrations\Contracts\ResourceResponse;
use App\Integrations\InsonInsurance\DataObjects\Kasko\InspectionResult;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Log;

class GenerateResponse implements ResourceResponse
{
    public int $result;
    public string $resultMessage;
    public ?string $contractId;
    public ?string $insurancePremium;
    public ?string $insuranceLiability;
    public ?InspectionResult $carInspectionResponse;

    public function __construct(Response $response)
    {
        $data = $response->object();



        $this->result = $data->result;
        $this->resultMessage = $data->result_message;
        $this->contractId = data_get($data, 'contract_id');
        $this->insurancePremium = data_get($data, 'insurance_premium');
        $this->insuranceLiability = data_get($data, 'insurance_liability');

        if (isset($data->carInspectionResponse)) {
            $this->carInspectionResponse = new InspectionResult(
                result: data_get($data, 'carInspectionResponse.result'),
                resultMessage: data_get($data, 'carInspectionResponse.resultMessage'),
                uuid: data_get($data, 'carInspectionResponse.uuid'),
                inspectionId: data_get($data, 'carInspectionResponse.inspection_id'),
            );
        }
    }
}

