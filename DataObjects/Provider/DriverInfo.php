<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Provider;

use App\Integrations\Contracts\DataObject;

class DriverInfo implements DataObject
{
    public function __construct(
        public readonly ?string $licenseNumber,
        public readonly ?string $licenseSeries,
        public readonly ?string $issueDate,
        public readonly ?string $owner,
        public readonly ?string $ownerBirthDate,
        public readonly ?array $modelDl,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            licenseNumber: $data['licenseNumber'] ?? null,
            licenseSeries: $data['licenseSeries'] ?? null,
            issueDate: $data['issueDate'] ?? null,
            owner: $data['owner'] ?? null,
            ownerBirthDate: $data['ownerBirthDate'] ?? null,
            modelDl: isset($data['modelDl']) ? array_map(fn (array $item) => ModelDlNew::fromArray($item), $data['modelDl']) : null,
        );
    }

    public function toArray(): array
    {
        return [
            'licenseNumber' => $this->licenseNumber,
            'licenseSeries' => $this->licenseSeries,
            'issueDate' => $this->issueDate,
            'owner' => $this->owner,
            'ownerBirthDate' => $this->ownerBirthDate,
            'modelDl' => isset($this->modelDl) ? array_map(fn (ModelDlNew $model) => $model->toArray(), $this->modelDl) : null,
        ];
    }
}
