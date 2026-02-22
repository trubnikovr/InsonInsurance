<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Provider;

use App\Integrations\Contracts\DataObject;

class DriverSummaryData implements DataObject
{
    public function __construct(
        public readonly ?DriverInfo $driverInfo,
        public readonly ?IsPensionerData $driverInfoSummaryIsPensioner,
        public readonly ?PersonData $driverPersonInfo,
        public readonly ?float $coefficient,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            driverInfo: isset($data['driverInfo']) ? DriverInfo::fromArray($data['driverInfo']) : null,
            driverInfoSummaryIsPensioner: isset($data['driverInfoSummaryIsPensioner']) ? IsPensionerData::fromArray($data['driverInfoSummaryIsPensioner']) : null,
            driverPersonInfo: isset($data['driverPersonInfo']) ? PersonData::fromArray($data['driverPersonInfo']) : null,
            coefficient: $data['coefficient'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'driverInfo' => $this->driverInfo?->toArray(),
            'driverInfoSummaryIsPensioner' => $this->driverInfoSummaryIsPensioner?->toArray(),
            'driverPersonInfo' => $this->driverPersonInfo?->toArray(),
            'coefficient' => $this->coefficient,
        ];
    }
}
