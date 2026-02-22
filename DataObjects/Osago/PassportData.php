<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Osago;

use App\Integrations\Contracts\DataObject;

class PassportData implements DataObject
{
    public function __construct(
        public readonly ?string $pinfl,
        public readonly string $seria,
        public readonly string $number,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            pinfl: $data['pinfl'] ?? null,
            seria: $data['seria'],
            number: $data['number'],
        );
    }

    public function toArray(): array
    {
        return [
            'pinfl' => $this->pinfl,
            'seria' => $this->seria,
            'number' => $this->number,
        ];
    }
}
