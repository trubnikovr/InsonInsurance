<?php

namespace App\Integrations\InsonInsurance\DataObjects\Kasko;

use App\Integrations\Contracts\DataObject;
use App\Integrations\InsonInsurance\Enums\ResponseCode;


class InspectionResult implements DataObject
{
    /**
     * @param int $result
     * @param string $resultMessage
     * @param string|null $uuid
     * @param string|null $inspectionId
     */
    public function __construct(
        public readonly int $result,
        public readonly string       $resultMessage,
        public readonly ?string      $uuid = null,
        public readonly ?string      $inspectionId = null
    ){}

    /**
     * @param array $data
     * @return InspectionResult
     */
    public static function fromArray(array $data): InspectionResult
    {
        return new self(
            result: data_get($data, 'result', 0),
            resultMessage: $data['result_message'],
            uuid: data_get($data, 'carInspectionResponse.uuid'),
            inspectionId: data_get($data, 'carInspectionResponse.inspection_id'),
        );
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'result' => $this->result,
            'result_message' => $this->resultMessage,
            'uuid' => $this->uuid,
            'inspection_id' => $this->inspectionId,
        ];
    }
}
