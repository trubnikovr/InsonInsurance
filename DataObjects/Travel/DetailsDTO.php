<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Travel;

use App\Integrations\Contracts\DataObject;

class DetailsDTO implements DataObject
{
    public function __construct(
        public readonly string $start_date,
        public readonly ?int $travel_type,
        public readonly ?int $activity_type,
        public readonly ?int $group_type,
        public readonly ?int $program_type,
        public readonly ?int $travel_days,
        public readonly ?int $multi_day_type,
        public readonly array $countries,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            start_date: $data['start_date'],
            travel_type: $data['travel_type'] ?? null,
            activity_type: $data['activity_type'] ?? null,
            group_type: $data['group_type'] ?? null,
            program_type: $data['program_type'] ?? null,
            travel_days: $data['travel_days'] ?? null,
            multi_day_type: $data['multi_day_type'] ?? null,
            countries: $data['countries'],
        );
    }

    public function toArray(): array
    {
        return [
            'start_date' => $this->start_date,
            'travel_type' => $this->travel_type,
            'activity_type' => $this->activity_type,
            'group_type' => $this->group_type,
            'program_type' => $this->program_type,
            'travel_days' => $this->travel_days,
            'multi_day_type' => $this->multi_day_type,
            'countries' => $this->countries,
        ];
    }
}
