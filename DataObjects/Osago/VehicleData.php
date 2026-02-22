<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Osago;

use App\Integrations\Contracts\DataObject;

class VehicleData implements DataObject
{
    public function __construct(
        public readonly ?TechPassportData $techPassport,
        public readonly string $modelName,
        public readonly int $markaId,
        public readonly int $modelId,
        public readonly string $engineNumber,
        public readonly int $typeId,
        public readonly int $issueYear,
        public readonly string $govNumber,
        public readonly string $bodyNumber,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            techPassport: isset($data['techPassport']) ? TechPassportData::fromArray($data['techPassport']) : null,
            modelName: $data['modelName'],
            markaId: $data['markaId'],
            modelId: $data['modelId'],
            engineNumber: $data['engineNumber'],
            typeId: $data['typeId'],
            issueYear: $data['issueYear'],
            govNumber: $data['govNumber'],
            bodyNumber: $data['bodyNumber'],
        );
    }

    public function toArray(): array
    {
        return [
            'techPassport' => $this->techPassport?->toArray(),
            'modelName' => $this->modelName,
            'markaId' => $this->markaId,
            'modelId' => $this->modelId,
            'engineNumber' => $this->engineNumber,
            'typeId' => $this->typeId,
            'issueYear' => $this->issueYear,
            'govNumber' => preg_replace('/\s+/', '', $this->govNumber),
            'bodyNumber' => $this->bodyNumber,
        ];
    }
}
