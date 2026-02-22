<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Provider;

use App\Integrations\Contracts\DataObject;

class ModelDlNew implements DataObject
{
    public function __construct(
        public readonly ?string $category,
        public readonly ?string $beginDate,
        public readonly ?string $endDate,
        public readonly ?string $comment,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            category: $data['category'] ?? null,
            beginDate: $data['beginDate'] ?? null,
            endDate: $data['endDate'] ?? null,
            comment: $data['comment'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'category' => $this->category,
            'beginDate' => $this->beginDate,
            'endDate' => $this->endDate,
            'comment' => $this->comment,
        ];
    }
}
