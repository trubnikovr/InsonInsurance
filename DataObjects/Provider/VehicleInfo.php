<?php

namespace App\Integrations\InsonInsurance\DataObjects\Provider;

use App\Integrations\Contracts\DataObject;

class VehicleInfo implements DataObject
{
    public function __construct(
        public readonly string $techPassportIssueDate,
        public readonly int $markaId,
        public readonly int $modelId,
        public readonly string $vehicleTypeId,
        public readonly string $modelName,
        public readonly string $vehicleColor,
        public readonly int $issueYear,
        public readonly string $bodyNumber,
        public readonly string $engineNumber,
    ) {}

    public static function fromArray(array $data): VehicleInfo {
        return new self(
            techPassportIssueDate: data_get($data, 'tech_passport_issue_date'),
            markaId: intval(data_get($data, 'marka_id')),
            modelId: intval(data_get($data, 'model_id')),
            vehicleTypeId: data_get($data, 'vehicle_type_id'),
            modelName: data_get($data, 'model_name'),
            vehicleColor: data_get($data, 'vehicle_color'),
            issueYear: intval(data_get($data, 'issue_year')),
            bodyNumber: data_get($data, 'body_number'),
            engineNumber: data_get($data, 'engine_number'),
        );
    }

    public function toArray(): array {
        return [
            'tech_passport_issue_date' => $this->techPassportIssueDate,
            'marka_id' => $this->markaId,
            'model_id' => $this->modelId,
            'vehicle_type_id' => $this->vehicleTypeId,
            'model_name' => $this->modelName,
            'vehicle_color' => $this->vehicleColor,
            'issue_year' => $this->issueYear,
            'body_number' => $this->bodyNumber,
            'engine_number' => $this->engineNumber,
        ];
    }
}
