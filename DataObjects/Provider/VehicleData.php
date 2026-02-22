<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Provider;

use App\Integrations\Contracts\DataObject;

class VehicleData implements DataObject
{
    public function __construct(
        public readonly ?string $techPassportIssueDate,
        public readonly ?int $issueYear,
        public readonly ?int $vehicleTypeId,
        public readonly ?int $useTerritoryId,
        public readonly ?string $bodyNumber,
        public readonly ?string $engineNumber,
        public readonly ?string $vehicleId,
        public readonly ?string $govNumber,
        public readonly ?string $modelName,
        public readonly ?int $modelId,
        public readonly ?int $markaId,
        public readonly ?string $markaName,
        public readonly ?string $vehicleColor,
        public readonly ?string $division,
        public readonly ?float $fullWeight,
        public readonly ?float $emptyWeight,
        public readonly ?int $fuelType,
        public readonly ?int $seats,
        public readonly ?int $stands,
        public readonly ?string $comment,
        public readonly ?string $pinfl,
        public readonly ?string $inn,
        public readonly ?string $owner,
        public readonly ?string $inspection,
        public readonly ?bool $isOwnerIndividual,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            techPassportIssueDate: $data['techPassportIssueDate'] ?? null,
            issueYear: $data['issueYear'] ?? null,
            vehicleTypeId: $data['vehicleTypeId'] ?? null,
            useTerritoryId: $data['useTerritoryId'] ?? null,
            bodyNumber: $data['bodyNumber'] ?? null,
            engineNumber: $data['engineNumber'] ?? null,
            vehicleId: $data['vehicleId'] ?? null,
            govNumber: $data['govNumber'] ?? null,
            modelName: $data['modelName'] ?? null,
            modelId: $data['modelId'] ?? null,
            markaId: $data['markaId'] ?? null,
            markaName: $data['markaName'] ?? null,
            vehicleColor: $data['vehicleColor'] ?? null,
            division: $data['division'] ?? null,
            fullWeight: $data['fullWeight'] ?? null,
            emptyWeight: $data['emptyWeight'] ?? null,
            fuelType: $data['fuelType'] ?? null,
            seats: $data['seats'] ?? null,
            stands: $data['stands'] ?? null,
            comment: $data['comment'] ?? null,
            pinfl: $data['pinfl'] ?? null,
            inn: $data['inn'] ?? null,
            owner: $data['owner'] ?? null,
            inspection: $data['inspection'] ?? null,
            isOwnerIndividual: $data['isOwnerIndividual'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'techPassportIssueDate' => $this->techPassportIssueDate,
            'issueYear' => $this->issueYear,
            'vehicleTypeId' => $this->vehicleTypeId,
            'useTerritoryId' => $this->useTerritoryId,
            'bodyNumber' => $this->bodyNumber,
            'engineNumber' => $this->engineNumber,
            'vehicleId' => $this->vehicleId,
            'govNumber' => $this->govNumber,
            'modelName' => $this->modelName,
            'modelId' => $this->modelId,
            'markaId' => $this->markaId,
            'markaName' => $this->markaName,
            'vehicleColor' => $this->vehicleColor,
            'division' => $this->division,
            'fullWeight' => $this->fullWeight,
            'emptyWeight' => $this->emptyWeight,
            'fuelType' => $this->fuelType,
            'seats' => $this->seats,
            'stands' => $this->stands,
            'comment' => $this->comment,
            'pinfl' => $this->pinfl,
            'inn' => $this->inn,
            'owner' => $this->owner,
            'inspection' => $this->inspection,
            'isOwnerIndividual' => $this->isOwnerIndividual,
        ];
    }
}
