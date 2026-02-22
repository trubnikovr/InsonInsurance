<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Osago;

use App\Integrations\Contracts\DataObject;
use Carbon\Carbon;

class PassportDataDTO implements DataObject
{
    public function __construct(
        public readonly ?string $pinfl,
        public readonly string $series,
        public readonly string $number,
        public readonly ?string $issuedBy,
        public readonly ?string $issueDate,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            pinfl: $data['pinfl'] ?? null,
            series: $data['series'],
            number: $data['number'],
            issuedBy: $data['issuedBy'] ?? null,
            issueDate: $data['issueDate'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'pinfl' => $this->pinfl,
            'series' => $this->series,
            'number' => $this->number,
            'issuedBy' => $this->issuedBy,
            'issueDate' => $this->issueDate ? Carbon::make($this->issueDate)->format('Y-m-d') : null,
        ];
    }
}
