<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Osago;

use App\Integrations\Contracts\DataObject;
use Carbon\Carbon;

class DriverData implements DataObject
{
    public function __construct(
        public readonly PassportDataDTO $passportData,
        public readonly FullNameDTO $fullName,
        public readonly string $licenseNumber,
        public readonly string $licenseSeries,
        public readonly int $relative,
        public readonly string $birthDate,
        public readonly string $licenseIssueDate,
        public readonly ?int $residentOfUzb,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            passportData: PassportDataDTO::fromArray($data['passportData']),
            fullName: FullNameDTO::fromArray($data['fullName']),
            licenseNumber: $data['licenseNumber'],
            licenseSeries: $data['licenseSeries'],
            relative: $data['relative'],
            birthDate: $data['birthDate'],
            licenseIssueDate: $data['licenseIssueDate'],
            residentOfUzb: $data['residentOfUzb'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'passportData' => $this->passportData->toArray(),
            'fullName' => $this->fullName->toArray(),
            'licenseNumber' => $this->licenseNumber,
            'licenseSeries' => $this->licenseSeries,
            'relative' => $this->relative,
            'birthDate' => Carbon::make($this->birthDate)->format('Y-m-d'),
            'licenseIssueDate' => Carbon::make($this->licenseIssueDate)->format('Y-m-d'),
            'residentOfUzb' => $this->residentOfUzb,
        ];
    }
}
